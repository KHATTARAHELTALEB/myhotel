<?php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Migrations\Migration;

class CreateRoomStatusTriggers extends Migration
{
    public function up(): void
    {
        // After inserting a client → set room to 'occupée'
        DB::unprepared('
            CREATE TRIGGER trg_after_insert_client
            AFTER INSERT ON clients
            FOR EACH ROW
            BEGIN
                UPDATE rooms
                SET statu_id = 2
                WHERE id = NEW.room_id;
            END
        ');
        // After deleting a client → set room to 'libre'
        DB::unprepared('
            CREATE TRIGGER trg_after_delete_client
            AFTER DELETE ON clients
            FOR EACH ROW
            BEGIN
                UPDATE rooms
                SET statu_id = 1
                WHERE id = OLD.room_id;
            END
        ');
    }

    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_insert_client');
        DB::unprepared('DROP TRIGGER IF EXISTS trg_after_delete_client');
    }
}
