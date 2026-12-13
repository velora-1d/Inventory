<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Support\Facades\Auth;

trait EnforcesWarehouseIsolation
{
    /**
     * Ensure a warehouse-scoped user can only access or mutate their assigned warehouse.
     */
    protected function authorizeWarehouse(?int $warehouseId): void
    {
        $user = Auth::user();

        if ($user && $user->warehouse_id && (int) $warehouseId !== (int) $user->warehouse_id) {
            abort(403, 'Anda tidak memiliki akses ke gudang tersebut.');
        }
    }

    /**
     * Ensure a warehouse-scoped user is associated with at least one of the given warehouses.
     *
     * @param  array<int, int|null>  $warehouseIds
     */
    protected function authorizeAnyWarehouse(array $warehouseIds): void
    {
        $user = Auth::user();

        if (! $user || ! $user->warehouse_id) {
            return;
        }

        $allowed = array_map('intval', array_filter($warehouseIds, fn ($id) => $id !== null));
        if (! in_array((int) $user->warehouse_id, $allowed, true)) {
            abort(403, 'Anda tidak memiliki akses ke gudang tersebut.');
        }
    }
}
