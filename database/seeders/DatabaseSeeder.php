<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Admin;
use App\Models\Statu;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Create default room statuses with original colors
        $statuses = [
            [
                'name' => 'libre',
                'color' => 'green'
            ],
            [
                'name' => 'occupée',
                'color' => 'red'
            ],
            [
                'name' => 'maintenance',
                'color' => 'orange'
            ],
        ];

        foreach ($statuses as $status) {
            Statu::create($status);
        }

        // Disable foreign key checks
        Schema::disableForeignKeyConstraints();

        // Clear the roles table
        DB::table('roles')->truncate();

        // Create only the three required roles with updated permissions
        $roles = [
            [
                'name' => 'Admin',
                'description' => 'Administrator with full access',
                'permissions' => json_encode([
                    'all',
                    'manage_staff',
                    'manage_rooms',
                    'manage_services',
                    'manage_bookings',
                    'manage_clients',
                    'manage_reclamations',
                    'view_dashboard',
                    'view_services'
                ]),
            ],
            [
                'name' => 'Manager',
                'description' => 'Hotel Manager',
                'permissions' => json_encode([
                    'manage_staff',
                    'manage_rooms',
                    'manage_services',
                    'manage_bookings',
                    'manage_clients',
                    'manage_reclamations',
                    'view_dashboard',
                    'view_services'
                ]),
            ],
            [
                'name' => 'Receptionist',
                'description' => 'Front Desk Staff',
                'permissions' => json_encode([
                    'manage_bookings',
                    'manage_clients',
                    'view_dashboard',
                    'view_services',
                    'view_rooms'
                ]),
            ]
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }

        // Re-enable foreign key checks
        Schema::enableForeignKeyConstraints();

        // Create default admin
        Admin::create([
            'name' => 'Admin',
            'email' => 'admin@myhotel.com',
            'password' => Hash::make('admin123'),
        ]);

        // Add default room statuses
        DB::table('status')->insertOrIgnore([
            [
                'name' => 'Available',
                'color' => '#28a745',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Occupied',
                'color' => '#dc3545',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Cleaning',
                'color' => '#ffc107',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Maintenance',
                'color' => '#6c757d',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
