<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\Contracts\AuditLogRepositoryInterface;
use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Repositories\Contracts\SettingsRepositoryInterface;
use App\Services\Pricing\PricingCalculatorService;
use Illuminate\Support\Facades\Log;

class ProductController extends Controller
{
    public function __construct(
        private readonly ProductRepositoryInterface $productRepository,
        private readonly SettingsRepositoryInterface $settingsRepository,
        private readonly PricingCalculatorService $pricingCalculatorService,
        private readonly AuditLogRepositoryInterface $auditLogRepository
    ) {
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'codigoBarras' => 'required|string|regex:/^[0-9A-Za-z\-_]+$/',
            'nombre'       => 'required|string|max:150',
            'material'     => 'required|string',
            'presentacion' => 'required|string|max:80',
            'pesoGramos'   => 'required|numeric|gt:0',
            'activo'       => 'nullable|boolean',
        ], [
            'codigoBarras.regex' => 'El código de barras solo puede contener letras, números y guiones.',
            'pesoGramos.gt'      => 'El peso promedio en gramos debe ser mayor a cero (0).',
        ]);

        $barcode = trim($validated['codigoBarras']);

        try {
            // Validar que el código de barras sea único
            $existing = $this->productRepository->find($barcode);
            if ($existing) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', "El código de barras '{$barcode}' ya está registrado con el producto: " . ($existing['nombre'] ?? 'Sin nombre'));
            }

            // Obtener configuración económica actual
            $settings = $this->settingsRepository->all();

            // Calcular valoración automática
            $weight = (float) $validated['pesoGramos'];
            $material = trim($validated['material']);
            $calc = $this->pricingCalculatorService->calculateForProduct($material, $weight, $settings);

            $payload = [
                'codigoBarras'             => $barcode,
                'nombre'                   => trim($validated['nombre']),
                'material'                 => $calc['materialNormalizado'],
                'presentacion'             => trim($validated['presentacion']),
                'pesoGramos'               => $weight,
                'ecoPoints'                => $calc['ecoPoints'],
                'valorComercial'           => $calc['valorComercial'],
                'precioKiloAplicado'       => $calc['precioKiloAplicado'],
                'factorConversionAplicado' => $calc['factorConversionAplicado'],
                'activo'                   => $request->has('activo'),
                'createdAt'                => (new \DateTimeImmutable())->format('Y-m-d H:i:s'),
                'ultimaActualizacion'      => (new \DateTimeImmutable())->format('Y-m-d H:i:s'),
            ];

            $this->productRepository->create($payload);

            $this->auditLogRepository->log(
                action: 'CREATE_PRODUCT',
                description: "Producto creado: {$payload['nombre']} ({$barcode}) — {$weight}g, {$calc['ecoPoints']} pts",
                userId: auth()->id() ?? 'admin',
                metadata: ['codigoBarras' => $barcode, 'newData' => $payload]
            );

            return redirect()->route('admin.settings.index')
                ->with('success', "Producto '{$payload['nombre']}' registrado exitosamente con {$calc['ecoPoints']} EcoPoints (Valor: Bs {$calc['valorComercial']}).");

        } catch (\Throwable $e) {
            Log::error('Error creating product: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error al crear producto: ' . $e->getMessage());
        }
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'nombre'       => 'required|string|max:150',
            'material'     => 'required|string',
            'presentacion' => 'required|string|max:80',
            'pesoGramos'   => 'required|numeric|gt:0',
            'activo'       => 'nullable|boolean',
        ], [
            'pesoGramos.gt' => 'El peso promedio en gramos debe ser mayor a cero (0).',
        ]);

        try {
            $existing = $this->productRepository->find($id);
            if (!$existing) {
                return redirect()->back()->with('error', "El producto no fue encontrado.");
            }

            // Obtener configuración económica actual
            $settings = $this->settingsRepository->all();

            $weight = (float) $validated['pesoGramos'];
            $material = trim($validated['material']);
            $calc = $this->pricingCalculatorService->calculateForProduct($material, $weight, $settings);

            $payload = [
                'codigoBarras'             => $id,
                'nombre'                   => trim($validated['nombre']),
                'material'                 => $calc['materialNormalizado'],
                'presentacion'             => trim($validated['presentacion']),
                'pesoGramos'               => $weight,
                'ecoPoints'                => $calc['ecoPoints'],
                'valorComercial'           => $calc['valorComercial'],
                'precioKiloAplicado'       => $calc['precioKiloAplicado'],
                'factorConversionAplicado' => $calc['factorConversionAplicado'],
                'activo'                   => $request->has('activo'),
                'ultimaActualizacion'      => (new \DateTimeImmutable())->format('Y-m-d H:i:s'),
            ];

            $this->productRepository->update($id, $payload);

            $this->auditLogRepository->log(
                action: 'UPDATE_PRODUCT',
                description: "Producto actualizado: {$payload['nombre']} ({$id}) — {$weight}g, {$calc['ecoPoints']} pts",
                userId: auth()->id() ?? 'admin',
                metadata: [
                    'codigoBarras' => $id,
                    'oldData' => [
                        'pesoGramos' => $existing['pesoGramos'] ?? null,
                        'ecoPoints' => $existing['ecoPoints'] ?? null,
                        'valorComercial' => $existing['valorComercial'] ?? null,
                    ],
                    'newData' => $payload,
                ]
            );

            return redirect()->route('admin.settings.index')
                ->with('success', "Producto '{$payload['nombre']}' actualizado exitosamente con {$calc['ecoPoints']} EcoPoints.");

        } catch (\Throwable $e) {
            Log::error('Error updating product: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error al actualizar producto: ' . $e->getMessage());
        }
    }

    public function destroy(string $id)
    {
        try {
            $existing = $this->productRepository->find($id);
            $this->productRepository->delete($id);

            $this->auditLogRepository->log(
                action: 'DELETE_PRODUCT',
                description: "Producto eliminado: " . ($existing['nombre'] ?? $id) . " ({$id})",
                userId: auth()->id() ?? 'admin',
                metadata: ['codigoBarras' => $id]
            );

            return redirect()->route('admin.settings.index')
                ->with('success', 'Producto eliminado exitosamente.');
        } catch (\Throwable $e) {
            Log::error('Error deleting product: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Error al eliminar producto: ' . $e->getMessage());
        }
    }
}
