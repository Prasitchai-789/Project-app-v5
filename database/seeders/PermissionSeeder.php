<?php

namespace Database\Seeders;

use App\Enums\AppPermission;
use App\Enums\AppRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = collect(AppPermission::cases())
            ->map(fn (AppPermission $permission) => Permission::firstOrCreate([
                'name' => $permission->value,
                'guard_name' => 'web',
            ]));

        $developer = Role::firstOrCreate([
            'name' => AppRole::Developer->value,
            'guard_name' => 'web',
        ]);

        $developer->syncPermissions($permissions);

        User::query()
            ->where('email', 'test@example.com')
            ->first()
            ?->assignRole($developer);
    }
}
