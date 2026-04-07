<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('description')->nullable();
            $table->json('permissions')->nullable();
            $table->timestamps();
        });

        // Insert default roles
        DB::table('roles')->insert([
            [
                'name' => 'Admin',
                'description' => 'Administrator with full access',
                'permissions' => json_encode(['all']),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Manager',
                'description' => 'Hotel Manager',
                'permissions' => json_encode(['manage_staff', 'manage_rooms', 'manage_bookings']),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Receptionist',
                'description' => 'Front Desk Staff',
                'permissions' => json_encode(['view_rooms', 'manage_bookings']),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Housekeeper',
                'description' => 'Housekeeping Staff',
                'permissions' => json_encode(['view_rooms', 'update_room_status']),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
