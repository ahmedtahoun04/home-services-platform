<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // The first Homely release already stored applications as JSON.
        if (Schema::hasColumn('provider_applications', 'listing')) {
            Schema::table('provider_applications', function (Blueprint $table) {
                $table->json('listing')->nullable()->change();
                $table->string('phone', 32)->nullable();
                $table->string('service_category', 100)->nullable();
                $table->unsignedTinyInteger('experience_years')->default(0);
                $table->string('district', 100)->nullable();
                $table->text('bio')->nullable();
                $table->string('status', 20)->default('pending')->change();
                $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('reviewed_at')->nullable();
            });

            DB::table('provider_applications')->orderBy('id')->eachById(function ($row) {
                $listing = json_decode($row->listing, true, flags: JSON_THROW_ON_ERROR);
                $profile = json_decode(DB::table('users')->where('id', $row->user_id)->value('profile') ?? '{}', true);
                DB::table('provider_applications')->where('id', $row->id)->update([
                    'status' => strtolower($row->status),
                    'phone' => $profile['phone'] ?? '',
                    'service_category' => $listing['category'],
                    'district' => $listing['areas'][0],
                    'bio' => $listing['description'],
                    'experience_years' => $listing['experience'],
                ]);
            });

            return;
        }

        Schema::create('provider_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('phone', 30);
            $table->string('service_category', 100);
            $table->unsignedTinyInteger('experience_years')->default(0);
            $table->string('district', 100);
            $table->text('bio');
            $table->string('status', 20)->default('pending')->index();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('provider_applications', 'listing')) {
            Schema::table('provider_applications', function (Blueprint $table) {
                $table->dropConstrainedForeignId('reviewed_by');
                $table->dropColumn(['phone', 'service_category', 'district', 'bio', 'experience_years', 'reviewed_at']);
                $table->string('status')->default('Pending')->change();
            });
            foreach (['Pending', 'Approved', 'Rejected'] as $status) {
                DB::table('provider_applications')->where('status', strtolower($status))->update(['status' => $status]);
            }

            return;
        }

        Schema::dropIfExists('provider_applications');
    }
};
