<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockIn;
use App\Models\Supplier;
use App\Models\Unit;
use App\Models\User;
use App\Models\Warehouse;
use Database\Seeders\InventoryMasterSeeder;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class WarehouseIsolationAndPermissionTest extends TestCase
{
    use RefreshDatabase;

    private Warehouse $warehouseA;
    private Warehouse $warehouseB;
    private User $staffA;
    private User $admin;
    private Product $product;
    private Unit $unit;
    private Supplier $supplier;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleAndPermissionSeeder::class);

        $this->warehouseA = Warehouse::create([
            'code' => 'WH-A',
            'name' => 'Gudang A',
            'status' => 'active',
        ]);

        $this->warehouseB = Warehouse::create([
            'code' => 'WH-B',
            'name' => 'Gudang B',
            'status' => 'active',
        ]);

        $this->admin = User::factory()->create(['warehouse_id' => null, 'status' => 'active']);
        $this->admin->assignRole('Admin');

        $this->staffA = User::factory()->create(['warehouse_id' => $this->warehouseA->id, 'status' => 'active']);
        $this->staffA->assignRole('Staff Gudang');

        $category = Category::create(['name' => 'Umum', 'status' => 'active']);
        $this->unit = Unit::create(['name' => 'Pcs', 'symbol' => 'pcs', 'status' => 'active']);
        $this->supplier = Supplier::create(['code' => 'SUP-01', 'name' => 'Supplier Test', 'status' => 'active']);

        $this->product = Product::create([
            'sku' => 'SKU-TEST-001',
            'name' => 'Produk Uji',
            'category_id' => $category->id,
            'base_unit_id' => $this->unit->id,
            'purchase_price' => 10000,
            'sale_price' => 15000,
            'avg_price' => 10000,
            'min_stock' => 5,
            'status' => 'active',
        ]);
    }

    public function test_staff_cannot_create_stock_in_for_other_warehouse(): void
    {
        $response = $this->actingAs($this->staffA)->post('/stock-ins', [
            'transaction_date' => '2026-01-10',
            'supplier_id' => $this->supplier->id,
            'warehouse_id' => $this->warehouseB->id,
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'unit_id' => $this->unit->id,
                    'qty' => 5,
                    'price' => 10000,
                ],
            ],
        ]);

        $response->assertForbidden();
        $this->assertDatabaseCount('stock_ins', 0);
    }

    public function test_staff_can_create_stock_in_for_assigned_warehouse_only(): void
    {
        $response = $this->actingAs($this->staffA)->post('/stock-ins', [
            'transaction_date' => '2026-01-10',
            'supplier_id' => $this->supplier->id,
            'warehouse_id' => $this->warehouseA->id,
            'items' => [
                [
                    'product_id' => $this->product->id,
                    'unit_id' => $this->unit->id,
                    'qty' => 5,
                    'price' => 10000,
                ],
            ],
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('stock_ins', [
            'warehouse_id' => $this->warehouseA->id,
            'status' => 'draft',
        ]);
    }

    public function test_staff_cannot_view_or_confirm_other_warehouse_stock_in(): void
    {
        $stockInB = StockIn::create([
            'transaction_no' => 'SI-20260110-0001',
            'transaction_date' => '2026-01-10',
            'supplier_id' => $this->supplier->id,
            'warehouse_id' => $this->warehouseB->id,
            'status' => 'draft',
            'created_by' => $this->admin->id,
        ]);

        $this->actingAs($this->staffA)
            ->getJson("/stock-ins/{$stockInB->id}")
            ->assertForbidden();

        // Give staffA barang_masuk.create to ensure warehouse isolation blocks confirm too
        $this->staffA->givePermissionTo('barang_masuk.create');

        $this->actingAs($this->staffA)
            ->post("/stock-ins/{$stockInB->id}/confirm")
            ->assertForbidden();
    }

    public function test_patch_routes_enforce_update_permissions(): void
    {
        $response = $this->actingAs($this->staffA)
            ->patchJson("/products/{$this->product->id}", [
                'name' => 'Unauthorized Rename',
            ]);

        $response->assertForbidden();
        $this->assertDatabaseHas('products', [
            'id' => $this->product->id,
            'name' => 'Produk Uji',
        ]);
    }

    public function test_built_in_roles_cannot_be_renamed_or_deleted(): void
    {
        $adminRole = Role::where('name', 'Admin')->firstOrFail();

        $this->actingAs($this->admin)
            ->put("/roles/{$adminRole->id}", [
                'name' => 'RenamedAdmin',
                'permissions' => ['dashboard.view'],
            ])
            ->assertSessionHas('error');

        $this->assertDatabaseHas('roles', ['id' => $adminRole->id, 'name' => 'Admin']);

        $this->actingAs($this->admin)
            ->delete("/roles/{$adminRole->id}")
            ->assertSessionHas('error');

        $this->assertDatabaseHas('roles', ['id' => $adminRole->id]);
    }

    public function test_non_admin_cannot_access_diagnostic_endpoints(): void
    {
        $this->actingAs($this->staffA)
            ->post('/settings/user/test-db')
            ->assertRedirect(route('dashboard'));

        $this->actingAs($this->staffA)
            ->post('/settings/user/test-s3')
            ->assertRedirect(route('dashboard'));
    }

    public function test_demo_seeder_requires_strong_env_password(): void
    {
        putenv('INVENTORY_DEMO_PASSWORD=short');

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('INVENTORY_DEMO_PASSWORD');

        (new InventoryMasterSeeder())->run();
    }
}
