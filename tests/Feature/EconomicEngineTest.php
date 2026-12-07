<?php

namespace Tests\Feature;

use App\Models\FirestoreUser;
use App\Models\Incentive;
use App\Repositories\Contracts\AuditLogRepositoryInterface;
use App\Repositories\Contracts\IncentiveRepositoryInterface;
use App\Repositories\Contracts\PriceHistoryRepositoryInterface;
use App\Repositories\Contracts\ProductRepositoryInterface;
use App\Repositories\Contracts\RedemptionRepositoryInterface;
use App\Repositories\Contracts\SettingsRepositoryInterface;
use App\Repositories\Contracts\TransactionRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Services\Pricing\PricingCalculatorService;
use Tests\TestCase;

class EconomicEngineTest extends TestCase
{
    private function makeUser(string $role, string $uid = 'uid-test'): FirestoreUser
    {
        return new FirestoreUser(
            uid: $uid,
            name: 'Admin Prueba',
            email: strtolower($role) . '@qomer.test',
            role: $role,
            status: 'ACTIVE'
        );
    }

    public function test_pricing_calculator_matches_official_pet_and_incentive_formulas(): void
    {
        $service = new PricingCalculatorService();
        $settings = [
            'precioKiloPet'      => 3.00,
            'precioKiloAluminio' => 27.00,
            'factorConversion'   => 100,
        ];

        // Ejemplo oficial del PET: 73g a Bs 3/kg con factor 100 -> Bs 0.219 -> 22 EcoPoints
        $petResult = $service->calculateForProduct('PET', 73, $settings);
        $this->assertEquals('PET', $petResult['materialNormalizado']);
        $this->assertEquals(0.219, $petResult['valorComercial']);
        $this->assertEquals(22, $petResult['ecoPoints']);

        // Ejemplo oficial de Aluminio: 15g a Bs 27/kg con factor 100 -> Bs 0.405 -> 41 EcoPoints
        $alumResult = $service->calculateForProduct('Lata de aluminio', 15, $settings);
        $this->assertEquals('ALUMINIO', $alumResult['materialNormalizado']);
        $this->assertEquals(0.405, $alumResult['valorComercial']);
        $this->assertEquals(41, $alumResult['ecoPoints']);

        // Ejemplo oficial de Incentivo: Tomatodo Bs 20 con factor 100 -> 2000 EcoPoints
        $incResult = $service->calculateForIncentive(20, $settings);
        $this->assertEquals(20.00, $incResult['valorBs']);
        $this->assertEquals(100.0, $incResult['factorConversionAplicado']);
        $this->assertEquals(2000, $incResult['ecoPointsRequired']);
    }

    public function test_admin_can_update_pet_and_aluminum_prices_and_recalculates_only_weighted_products_without_touching_history(): void
    {
        $admin = $this->makeUser('ADMIN', 'admin-1');

        $savedSettings = [];
        $updatedProducts = [];
        $priceHistoryEntries = [];
        $auditEntries = [];

        $settingsRepo = new class($savedSettings) implements SettingsRepositoryInterface {
            public function __construct(public array &$saved) {}
            public function all(): array {
                return [
                    'precioKiloPet'      => 3.00,
                    'precioKiloAluminio' => 27.00,
                    'factorConversion'   => 100,
                ];
            }
            public function get(string $key, mixed $default = null): mixed { return $this->all()[$key] ?? $default; }
            public function set(string $key, mixed $value): void {}
            public function setMany(array $data): void { $this->saved = $data; }
        };

        $productRepo = new class($updatedProducts) implements ProductRepositoryInterface {
            public function __construct(public array &$updated) {}
            public function all(): array {
                return [
                    ['id' => '777001', 'codigoBarras' => '777001', 'nombre' => 'Botella 3L', 'material' => 'PET', 'pesoGramos' => 73, 'ecoPoints' => 22],
                    ['id' => '777002', 'codigoBarras' => '777002', 'nombre' => 'Lata 350ml', 'material' => 'ALUMINIO', 'pesoGramos' => 15, 'ecoPoints' => 41],
                    ['id' => '777003', 'codigoBarras' => '777003', 'nombre' => 'Envase Sin Peso', 'material' => 'PET', 'ecoPoints' => 3],
                ];
            }
            public function find(string $id): ?array { return null; }
            public function create(array $data): void {}
            public function update(string $id, array $data): void { $this->updated[$id] = $data; }
            public function delete(string $id): void {}
        };

        $priceHistoryRepo = new class($priceHistoryEntries) implements PriceHistoryRepositoryInterface {
            public function __construct(public array &$entries) {}
            public function all(int $limit = 50): array { return []; }
            public function create(array $data): void { $this->entries[] = $data; }
        };

        $auditRepo = new class($auditEntries) implements AuditLogRepositoryInterface {
            public function __construct(public array &$entries) {}
            public function all(): array { return []; }
            public function log(string $action, string $description, ?string $userId = null, ?array $metadata = null): void {
                $this->entries[] = compact('action', 'description', 'userId', 'metadata');
            }
            public function getRecent(int $limit = 50): array { return []; }
        };

        $incentiveRepo = new class implements IncentiveRepositoryInterface {
            public function all(): array { return []; }
            public function find(string $id): ?Incentive { return null; }
            public function create(array $data): string { return ''; }
            public function update(string $id, array $data): void {}
            public function delete(string $id): void {}
            public function toggleAvailability(string $id): bool { return true; }
            public function seedDefaults(): int { return 0; }
        };

        // Garantizar que no se tocan usuarios, transacciones ni canjes históricos
        $userMock = $this->createMock(UserRepositoryInterface::class);
        $userMock->expects($this->never())->method($this->anything());
        $txMock = $this->createMock(TransactionRepositoryInterface::class);
        $txMock->expects($this->never())->method($this->anything());
        $redMock = $this->createMock(RedemptionRepositoryInterface::class);
        $redMock->expects($this->never())->method($this->anything());

        $this->app->instance(SettingsRepositoryInterface::class, $settingsRepo);
        $this->app->instance(ProductRepositoryInterface::class, $productRepo);
        $this->app->instance(PriceHistoryRepositoryInterface::class, $priceHistoryRepo);
        $this->app->instance(AuditLogRepositoryInterface::class, $auditRepo);
        $this->app->instance(IncentiveRepositoryInterface::class, $incentiveRepo);
        $this->app->instance(UserRepositoryInterface::class, $userMock);
        $this->app->instance(TransactionRepositoryInterface::class, $txMock);
        $this->app->instance(RedemptionRepositoryInterface::class, $redMock);

        $response = $this->actingAs($admin)->put(route('admin.settings.pricing'), [
            'precioKiloPet'      => 4.00,
            'precioKiloAluminio' => 30.00,
            'factorConversion'   => 100,
        ]);

        $response->assertRedirect(route('admin.settings.index'));
        $response->assertSessionHas('success');

        // Settings guardados
        $this->assertEquals(4.00, $savedSettings['precioKiloPet']);
        $this->assertEquals(30.00, $savedSettings['precioKiloAluminio']);

        // Productos con peso recalculados (73g * 4 / 1000 * 100 = 29.2 -> 29; 15g * 30 / 1000 * 100 = 45)
        $this->assertArrayHasKey('777001', $updatedProducts);
        $this->assertEquals(29, $updatedProducts['777001']['ecoPoints']);
        $this->assertArrayHasKey('777002', $updatedProducts);
        $this->assertEquals(45, $updatedProducts['777002']['ecoPoints']);

        // Producto sin peso NO se modifica ni se inventa su peso
        $this->assertArrayNotHasKey('777003', $updatedProducts);

        // Historial de precios y auditoría registrados
        $this->assertCount(2, $priceHistoryEntries);
        $this->assertEquals('PET', $priceHistoryEntries[0]['material']);
        $this->assertEquals(3.0, $priceHistoryEntries[0]['precioAnterior']);
        $this->assertEquals(4.0, $priceHistoryEntries[0]['precioNuevo']);
        $this->assertEquals('ALUMINIO', $priceHistoryEntries[1]['material']);
        $this->assertEquals('UPDATE_ECONOMIC_PRICING', $auditEntries[0]['action']);
    }

    public function test_admin_creates_incentive_in_bs_and_ecopoints_are_calculated_automatically(): void
    {
        $admin = $this->makeUser('ADMIN', 'admin-1');

        $createdPayloads = [];
        $auditEntries = [];

        $settingsRepo = new class implements SettingsRepositoryInterface {
            public function all(): array { return ['factorConversion' => 100]; }
            public function get(string $key, mixed $default = null): mixed { return 100; }
            public function set(string $key, mixed $value): void {}
            public function setMany(array $data): void {}
        };

        $incentiveRepo = new class($createdPayloads) implements IncentiveRepositoryInterface {
            public function __construct(public array &$created) {}
            public function all(): array { return []; }
            public function find(string $id): ?Incentive { return null; }
            public function create(array $data): string {
                $this->created[] = $data;
                return 'inc_tomatodo';
            }
            public function update(string $id, array $data): void {}
            public function delete(string $id): void {}
            public function toggleAvailability(string $id): bool { return true; }
            public function seedDefaults(): int { return 0; }
        };

        $auditRepo = new class($auditEntries) implements AuditLogRepositoryInterface {
            public function __construct(public array &$entries) {}
            public function all(): array { return []; }
            public function log(string $action, string $description, ?string $userId = null, ?array $metadata = null): void {
                $this->entries[] = compact('action', 'description', 'userId', 'metadata');
            }
            public function getRecent(int $limit = 50): array { return []; }
        };

        $this->app->instance(SettingsRepositoryInterface::class, $settingsRepo);
        $this->app->instance(IncentiveRepositoryInterface::class, $incentiveRepo);
        $this->app->instance(AuditLogRepositoryInterface::class, $auditRepo);

        $response = $this->actingAs($admin)->post(route('admin.incentives.store'), [
            'title'             => 'Tomatodo Ecológico',
            'description'       => 'Tomatodo reutilizable Qomer Life',
            'valorBs'           => 20,
            'category'          => 'Merchandising',
            'availableQuantity' => 15,
            'isAvailable'       => '1',
        ]);

        $response->assertRedirect(route('admin.incentives.index'));
        $response->assertSessionHas('success');

        $this->assertCount(1, $createdPayloads);
        $this->assertEquals(20.0, $createdPayloads[0]['valorBs']);
        $this->assertEquals(100.0, $createdPayloads[0]['factorConversionAplicado']);
        $this->assertEquals(2000, $createdPayloads[0]['ecoPointsRequired']);
        $this->assertEquals('CREATE_INCENTIVE', $auditEntries[0]['action']);
    }

    public function test_changing_conversion_factor_updates_future_incentives_without_touching_redemptions(): void
    {
        $admin = $this->makeUser('ADMIN', 'admin-1');

        $updatedIncentives = [];
        $priceHistoryEntries = [];

        $settingsRepo = new class implements SettingsRepositoryInterface {
            public function all(): array {
                return ['precioKiloPet' => 3.00, 'precioKiloAluminio' => 27.00, 'factorConversion' => 100];
            }
            public function get(string $key, mixed $default = null): mixed { return $this->all()[$key] ?? $default; }
            public function set(string $key, mixed $value): void {}
            public function setMany(array $data): void {}
        };

        $productRepo = new class implements ProductRepositoryInterface {
            public function all(): array { return []; }
            public function find(string $id): ?array { return null; }
            public function create(array $data): void {}
            public function update(string $id, array $data): void {}
            public function delete(string $id): void {}
        };

        $incentiveRepo = new class($updatedIncentives) implements IncentiveRepositoryInterface {
            public function __construct(public array &$updated) {}
            public function all(): array {
                return [
                    new Incentive(
                        id: 'inc_tomatodo',
                        title: 'Tomatodo',
                        description: 'Desc',
                        ecoPointsRequired: 2000,
                        category: 'Merchandising',
                        availableQuantity: 10,
                        isAvailable: true,
                        valorBs: 20.0,
                        factorConversionAplicado: 100.0
                    ),
                ];
            }
            public function find(string $id): ?Incentive { return null; }
            public function create(array $data): string { return ''; }
            public function update(string $id, array $data): void { $this->updated[$id] = $data; }
            public function delete(string $id): void {}
            public function toggleAvailability(string $id): bool { return true; }
            public function seedDefaults(): int { return 0; }
        };

        $priceHistoryRepo = new class($priceHistoryEntries) implements PriceHistoryRepositoryInterface {
            public function __construct(public array &$entries) {}
            public function all(int $limit = 50): array { return []; }
            public function create(array $data): void { $this->entries[] = $data; }
        };

        $auditRepo = new class implements AuditLogRepositoryInterface {
            public function all(): array { return []; }
            public function log(string $action, string $description, ?string $userId = null, ?array $metadata = null): void {}
            public function getRecent(int $limit = 50): array { return []; }
        };

        $redMock = $this->createMock(RedemptionRepositoryInterface::class);
        $redMock->expects($this->never())->method($this->anything());

        $this->app->instance(SettingsRepositoryInterface::class, $settingsRepo);
        $this->app->instance(ProductRepositoryInterface::class, $productRepo);
        $this->app->instance(IncentiveRepositoryInterface::class, $incentiveRepo);
        $this->app->instance(PriceHistoryRepositoryInterface::class, $priceHistoryRepo);
        $this->app->instance(AuditLogRepositoryInterface::class, $auditRepo);
        $this->app->instance(RedemptionRepositoryInterface::class, $redMock);

        $response = $this->actingAs($admin)->put(route('admin.settings.pricing'), [
            'precioKiloPet'      => 3.00,
            'precioKiloAluminio' => 27.00,
            'factorConversion'   => 120,
        ]);

        $response->assertRedirect(route('admin.settings.index'));
        $this->assertArrayHasKey('inc_tomatodo', $updatedIncentives);
        $this->assertEquals(2400, $updatedIncentives['inc_tomatodo']['ecoPointsRequired']);
        $this->assertEquals(120.0, $updatedIncentives['inc_tomatodo']['factorConversionAplicado']);
        $this->assertEquals('FACTOR_CONVERSION', $priceHistoryEntries[0]['material']);
    }

    public function test_normal_user_cannot_access_economic_settings_products_or_incentives(): void
    {
        $normalUser = $this->makeUser('USER', 'user-1');

        $this->actingAs($normalUser)->put(route('admin.settings.pricing'), [
            'precioKiloPet' => 99,
            'precioKiloAluminio' => 99,
            'factorConversion' => 999,
        ])->assertStatus(403);

        $this->actingAs($normalUser)->post(route('admin.products.store'), [])->assertStatus(403);
        $this->actingAs($normalUser)->post(route('admin.incentives.store'), [])->assertStatus(403);
        $this->actingAs($normalUser)->get(route('admin.incentives.create'))->assertStatus(403);
    }

    public function test_incentive_create_view_renders_bs_field_and_conversion_factor(): void
    {
        $admin = $this->makeUser('ADMIN', 'admin-1');
        $settingsRepo = new class implements SettingsRepositoryInterface {
            public function all(): array { return ['factorConversion' => 100]; }
            public function get(string $key, mixed $default = null): mixed { return 100; }
            public function set(string $key, mixed $value): void {}
            public function setMany(array $data): void {}
        };
        $this->app->instance(SettingsRepositoryInterface::class, $settingsRepo);

        $response = $this->actingAs($admin)->get(route('admin.incentives.create'));
        $response->assertStatus(200);
        $response->assertSee('Valor Estimado en Bolivianos (Bs)');
        $response->assertSee('Costo Calculado Automáticamente');
        $response->assertSee('Tomatodo Bs 20 = 2.000 EcoPoints');
    }
}
