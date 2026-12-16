<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            $table->timestamp('read_at')->nullable();
        });
        Schema::table('bookings', function (Blueprint $table) {
            $table->foreignId('provider_id')->nullable()->constrained('users')->nullOnDelete();
        });

        // Existing personal listings keep their owner. Shared services retain their assignments.
        DB::table('services')->whereNotNull('provider_id')->eachById(function ($service) {
            $application = DB::table('provider_applications')->where('user_id', $service->provider_id)->value('id');
            if ($application) {
                DB::table('provider_application_service')->insertOrIgnore([
                    'provider_application_id' => $application, 'service_id' => $service->id,
                    'created_at' => now(), 'updated_at' => now(),
                ]);
                DB::table('bookings')->where('service_id', $service->id)->update(['provider_id' => $service->provider_id]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', fn (Blueprint $table) => $table->dropConstrainedForeignId('provider_id'));
        Schema::table('messages', fn (Blueprint $table) => $table->dropColumn('read_at'));
    }
};
