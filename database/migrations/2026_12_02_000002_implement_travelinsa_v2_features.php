<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Users: status aktif & pengunci maksimal 1 pengelola aktif
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('remember_token');
            }
            if (!Schema::hasColumn('users', 'is_pengelola_active')) {
                $table->boolean('is_pengelola_active')->default(false)->after('is_active');
            }
        });

        // Sinkronkan akun Pengelola Wisata eksisting: hanya 1 akun pertama yang aktif (tanpa menambah akun baru)
        $pengelolaRoleId = DB::table('roles')->where('name', 'Pengelola Wisata')->value('id');
        if ($pengelolaRoleId) {
            $pengelolaUserIds = DB::table('model_has_roles')
                ->where('role_id', $pengelolaRoleId)
                ->where('model_type', 'App\\Models\\User')
                ->orderBy('model_id', 'asc')
                ->pluck('model_id')
                ->values();

            if ($pengelolaUserIds->isNotEmpty()) {
                $primaryId = $pengelolaUserIds->first();
                DB::table('users')->where('id', $primaryId)->update([
                    'is_active' => true,
                    'is_pengelola_active' => true,
                ]);

                $extraIds = $pengelolaUserIds->slice(1)->values();
                if ($extraIds->isNotEmpty()) {
                    DB::table('users')->whereIn('id', $extraIds->all())->update([
                        'is_active' => false,
                        'is_pengelola_active' => false,
                    ]);
                }
            }
        }

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('DROP INDEX IF EXISTS users_single_active_pengelola_unique');
            DB::statement('CREATE UNIQUE INDEX users_single_active_pengelola_unique ON users (is_pengelola_active) WHERE is_pengelola_active = true');
        }

        // 2. Destinations: status buka / tutup sementara & biaya operasional opsional
        Schema::table('destinations', function (Blueprint $table) {
            if (!Schema::hasColumn('destinations', 'operational_status')) {
                $table->string('operational_status', 30)->default('buka')->after('is_active');
            }
            if (!Schema::hasColumn('destinations', 'closed_note')) {
                $table->string('closed_note')->nullable()->after('operational_status');
            }
            if (!Schema::hasColumn('destinations', 'operational_cost')) {
                $table->decimal('operational_cost', 12, 2)->nullable()->after('default_quota');
            }
        });

        // 3. Bookings: status REJECTED & alasan penolakan + hentikan timer pada WAITING_VERIFICATION
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'rejection_reason')) {
                $table->text('rejection_reason')->nullable()->after('payment_proof');
            }
            if (!Schema::hasColumn('bookings', 'rejected_at')) {
                $table->timestamp('rejected_at')->nullable()->after('rejection_reason');
            }
        });

        DB::table('bookings')->where('status', 'WAITING_VERIFICATION')->update(['payment_deadline' => null]);

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE bookings DROP CONSTRAINT IF EXISTS bookings_status_check');
            DB::statement("ALTER TABLE bookings ADD CONSTRAINT bookings_status_check CHECK (status::text = ANY (ARRAY['PENDING'::text, 'WAITING_VERIFICATION'::text, 'REJECTED'::text, 'PAID'::text, 'CANCELLED'::text, 'EXPIRED'::text]))");
        }

        // 4. Booking Passengers: data wajib terpisah per lembar tiket
        if (!Schema::hasTable('booking_passengers')) {
            Schema::create('booking_passengers', function (Blueprint $table) {
                $table->id();
                $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
                $table->foreignId('eticket_id')->nullable()->constrained('etickets')->nullOnDelete();
                $table->unsignedTinyInteger('ticket_number');
                $table->string('full_name');
                $table->string('phone', 30);
                $table->string('email');
                $table->string('nik', 16);
                $table->timestamps();
            });
        }

        // 5. Reviews: cegah duplikat ulasan per pesanan
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('DROP INDEX IF EXISTS reviews_booking_id_unique');
            DB::statement('CREATE UNIQUE INDEX reviews_booking_id_unique ON reviews (booking_id) WHERE booking_id IS NOT NULL');
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('DROP INDEX IF EXISTS reviews_booking_id_unique');
            DB::statement('ALTER TABLE bookings DROP CONSTRAINT IF EXISTS bookings_status_check');
            DB::statement("ALTER TABLE bookings ADD CONSTRAINT bookings_status_check CHECK (status::text = ANY (ARRAY['PENDING'::text, 'WAITING_VERIFICATION'::text, 'PAID'::text, 'CANCELLED'::text, 'EXPIRED'::text]))");
            DB::statement('DROP INDEX IF EXISTS users_single_active_pengelola_unique');
        }

        Schema::dropIfExists('booking_passengers');

        Schema::table('bookings', function (Blueprint $table) {
            foreach (['rejected_at', 'rejection_reason'] as $col) {
                if (Schema::hasColumn('bookings', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('destinations', function (Blueprint $table) {
            foreach (['operational_cost', 'closed_note', 'operational_status'] as $col) {
                if (Schema::hasColumn('destinations', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        Schema::table('users', function (Blueprint $table) {
            foreach (['is_pengelola_active', 'is_active'] as $col) {
                if (Schema::hasColumn('users', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
