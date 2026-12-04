<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE bookings ALTER COLUMN payment_proof TYPE text');
            DB::statement('ALTER TABLE payments ALTER COLUMN payment_proof TYPE text');
        } else {
            Schema::table('bookings', function (Blueprint $table) {
                $table->text('payment_proof')->nullable()->change();
            });
            Schema::table('payments', function (Blueprint $table) {
                $table->text('payment_proof')->nullable()->change();
            });
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE bookings ALTER COLUMN payment_proof TYPE varchar(255)');
            DB::statement('ALTER TABLE payments ALTER COLUMN payment_proof TYPE varchar(255)');
        } else {
            Schema::table('bookings', function (Blueprint $table) {
                $table->string('payment_proof')->nullable()->change();
            });
            Schema::table('payments', function (Blueprint $table) {
                $table->string('payment_proof')->nullable()->change();
            });
        }
    }
};
