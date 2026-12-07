<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Contracts\SettingsRepositoryInterface;
use App\Repositories\Contracts\AuditLogRepositoryInterface;
use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Repositories\Contracts\PriceHistoryRepositoryInterface;
use App\Repositories\Contracts\IncentiveRepositoryInterface;
use App\Services\Pricing\PricingCalculatorService;
use Illuminate\Support\Facades\Log;

class SettingsController extends Controller
{
    public function __construct(
        private readonly SettingsRepositoryInterface $settingsRepository,
        private readonly AuditLogRepositoryInterface $auditLogRepository,
        private readonly ProductRepositoryInterface $productRepository,
        private readonly PriceHistoryRepositoryInterface $priceHistoryRepository,
        private readonly IncentiveRepositoryInterface $incentiveRepository,
        private readonly PricingCalculatorService $pricingCalculatorService
    ) {
    }

    public function index()
    {
        $settings = [
            'maxDailyTransactions'       => 50,
            'systemActive'               => true,
            'systemName'                 => "Q'omer Life",
            'precioKiloPet'              => PricingCalculatorService::DEFAULT_PET_PRICE,
            'precioKiloAluminio'         => PricingCalculatorService::DEFAULT_ALUMINUM_PRICE,
            'factorConversion'           => PricingCalculatorService::DEFAULT_CONVERSION_FACTOR,
            'ultimaActualizacionPrecios' => null,
            'adminResponsablePrecios'    => null,
        ];

        $productos = [];
        $historialPrecios = [];

        try {
            $fetchedSettings = $this->settingsRepository->all();
            if ($fetchedSettings) {
                $settings = array_merge($settings, $fetchedSettings);
            }
            $productos = $this->productRepository->all();
            $historialPrecios = $this->priceHistoryRepository->all(30);
        } catch (\Throwable $e) {
            Log::error('Error fetching settings/products: ' . $e->getMessage());
        }

        return view('admin.settings.index', [
            'breadcrumbs'      => ['Dashboard' => route('admin.dashboard'), 'Configuración' => null],
            'settings'         => $settings,
            'productos'        => $productos,
            'historialPrecios' => $historialPrecios,
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'maxDailyTransactions' => 'required|integer|min:1',
            'systemName'           => 'required|string|max:100',
            'systemActive'         => 'nullable|boolean',
        ]);

        $validated['systemActive'] = $request->has('systemActive');

        try {
            $oldSettings = $this->settingsRepository->all();
            $this->settingsRepository->setMany($validated);

            $this->auditLogRepository->log(
                action: 'UPDATE_SETTINGS',
                description: "Parámetros generales actualizados",
                userId: auth()->id() ?? 'system',
                metadata: [
                    'resource'   => 'settings',
                    'resourceId' => 'general',
                    'oldData'    => $oldSettings ?: [],
                    'newData'    => $validated,
                ]
            );

            return redirect()->route('admin.settings.index')->with('success', 'Parámetros generales actualizados correctamente.');
        } catch (\Throwable $e) {
            Log::error('Error updating settings: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error al actualizar configuración: ' . $e->getMessage());
        }
    }

    /**
     * Actualiza la valoración económica de materiales reciclables y recalcula los productos automáticamente
     */
    public function updatePricing(Request $request)
    {
        $validated = $request->validate([
            'precioKiloPet'      => 'required|numeric|min:0.01',
            'precioKiloAluminio' => 'required|numeric|min:0.01',
            'factorConversion'   => 'required|numeric|min:1',
        ]);

        try {
            $oldSettings = $this->settingsRepository->all();
            $adminUser = auth()->user();
            $adminName = $adminUser->name ?? ($adminUser->email ?? 'Administrador Q\'omer');
            $adminId = $adminUser->uid ?? (auth()->id() ?? 'admin');
            $now = (new \DateTimeImmutable())->format('Y-m-d H:i:s');

            $oldPet = (float) ($oldSettings['precioKiloPet'] ?? PricingCalculatorService::DEFAULT_PET_PRICE);
            $newPet = (float) $validated['precioKiloPet'];

            $oldAlum = (float) ($oldSettings['precioKiloAluminio'] ?? PricingCalculatorService::DEFAULT_ALUMINUM_PRICE);
            $newAlum = (float) $validated['precioKiloAluminio'];

            $oldFactor = (float) ($oldSettings['factorConversion'] ?? PricingCalculatorService::DEFAULT_CONVERSION_FACTOR);
            $newFactor = (float) $validated['factorConversion'];

            // 1. Registrar cambios en el historial de precios
            if (abs($oldPet - $newPet) > 0.0001) {
                $this->priceHistoryRepository->create([
                    'material'         => 'PET',
                    'precioAnterior'   => $oldPet,
                    'precioNuevo'      => $newPet,
                    'unidad'           => 'Bs/kg',
                    'adminResponsable' => $adminName,
                    'adminId'          => $adminId,
                    'createdAt'        => $now,
                ]);
            }

            if (abs($oldAlum - $newAlum) > 0.0001) {
                $this->priceHistoryRepository->create([
                    'material'         => 'ALUMINIO',
                    'precioAnterior'   => $oldAlum,
                    'precioNuevo'      => $newAlum,
                    'unidad'           => 'Bs/kg',
                    'adminResponsable' => $adminName,
                    'adminId'          => $adminId,
                    'createdAt'        => $now,
                ]);
            }

            if (abs($oldFactor - $newFactor) > 0.0001) {
                $this->priceHistoryRepository->create([
                    'material'         => 'FACTOR_CONVERSION',
                    'precioAnterior'   => $oldFactor,
                    'precioNuevo'      => $newFactor,
                    'unidad'           => 'EcoPoints/Bs',
                    'adminResponsable' => $adminName,
                    'adminId'          => $adminId,
                    'createdAt'        => $now,
                ]);
            }

            // 2. Guardar nueva configuración económica
            $settingsPayload = [
                'precioKiloPet'              => $newPet,
                'precioKiloAluminio'         => $newAlum,
                'factorConversion'           => $newFactor,
                'ultimaActualizacionPrecios' => $now,
                'adminResponsablePrecios'    => $adminName,
            ];
            $this->settingsRepository->setMany($settingsPayload);

            // 3. Recalcular automáticamente los EcoPoints de los productos existentes
            $products = $this->productRepository->all();
            $recalculatedCount = 0;
            $mergedSettings = array_merge($oldSettings ?: [], $settingsPayload);

            foreach ($products as $product) {
                $weight = isset($product['pesoGramos']) ? (float) $product['pesoGramos'] : 0.0;
                if ($weight > 0) {
                    $material = $product['material'] ?? '';
                    $calc = $this->pricingCalculatorService->calculateForProduct($material, $weight, $mergedSettings);

                    $updateData = [
                        'ecoPoints'                => $calc['ecoPoints'],
                        'valorComercial'           => $calc['valorComercial'],
                        'precioKiloAplicado'       => $calc['precioKiloAplicado'],
                        'factorConversionAplicado' => $calc['factorConversionAplicado'],
                        'pesoGramos'               => $weight,
                        'ultimaActualizacion'      => $now,
                    ];

                    $this->productRepository->update($product['id'] ?? $product['codigoBarras'], $updateData);
                    $recalculatedCount++;
                }
            }

            // 4. Si cambió el factor de conversión, recalcular incentivos futuros que tengan valorBs configurado (sin alterar canjes históricos)
            $recalculatedIncentivesCount = 0;
            if (abs($oldFactor - $newFactor) > 0.0001) {
                $incentives = $this->incentiveRepository->all();
                foreach ($incentives as $incentive) {
                    if ($incentive->valorBs !== null && $incentive->valorBs > 0) {
                        $incCalc = $this->pricingCalculatorService->calculateForIncentive($incentive->valorBs, $mergedSettings);
                        if ($incCalc['ecoPointsRequired'] >= 1) {
                            $this->incentiveRepository->update($incentive->id, [
                                'title' => $incentive->title,
                                'description' => $incentive->description,
                                'category' => $incentive->category,
                                'availableQuantity' => $incentive->availableQuantity,
                                'isAvailable' => $incentive->isAvailable,
                                'imageUrl' => $incentive->imageUrl,
                                'valorBs' => $incCalc['valorBs'],
                                'factorConversionAplicado' => $incCalc['factorConversionAplicado'],
                                'ecoPointsRequired' => $incCalc['ecoPointsRequired'],
                            ]);
                            $recalculatedIncentivesCount++;
                        }
                    }
                }
            }

            // 5. Registro de auditoría
            $this->auditLogRepository->log(
                action: 'UPDATE_ECONOMIC_PRICING',
                description: "Actualización de precios: PET Bs {$newPet}/kg, Alum Bs {$newAlum}/kg, Factor {$newFactor}. Productos recalculados: {$recalculatedCount}. Incentivos recalculados: {$recalculatedIncentivesCount}",
                userId: $adminId,
                metadata: [
                    'resource'                    => 'settings',
                    'resourceId'                  => 'economic_pricing',
                    'oldData'                     => ['pet' => $oldPet, 'aluminio' => $oldAlum, 'factor' => $oldFactor],
                    'newData'                     => ['pet' => $newPet, 'aluminio' => $newAlum, 'factor' => $newFactor],
                    'recalculatedCount'           => $recalculatedCount,
                    'recalculatedIncentivesCount' => $recalculatedIncentivesCount,
                ]
            );

            $msg = "Precios de materiales actualizados correctamente. Se recalcularon automáticamente {$recalculatedCount} productos con peso configurado";
            if ($recalculatedIncentivesCount > 0) {
                $msg .= " y {$recalculatedIncentivesCount} incentivos según el nuevo factor de conversión";
            }
            $msg .= ".";
            return redirect()->route('admin.settings.index')->with('success', $msg);

        } catch (\Throwable $e) {
            Log::error('Error actualizando valoración económica: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error al actualizar precios: ' . $e->getMessage());
        }
    }
}
