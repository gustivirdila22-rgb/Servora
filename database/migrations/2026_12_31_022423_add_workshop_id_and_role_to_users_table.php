
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('workshop_id')
                ->nullable()
                ->after('id')
                ->constrained('workshops')
                ->nullOnDelete();

            $table->string('role')->default('admin_operasional')->after('password');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['workshop_id']);
            $table->dropColumn(['workshop_id', 'role']);
        });
    }
};
