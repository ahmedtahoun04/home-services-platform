<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->json('profile')->nullable();
        });
        Schema::table('services', function (Blueprint $table) {
            $table->foreignId('provider_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('provider')->nullable();
            $table->text('photo')->nullable();
            $table->text('avatar')->nullable();
            $table->unsignedSmallInteger('experience')->nullable();
            $table->unsignedSmallInteger('response_minutes')->nullable();
            $table->json('languages')->nullable();
            $table->json('areas')->nullable();
        });
        Schema::table('bookings', function (Blueprint $table) {
            $table->json('snapshot')->nullable();
            $table->json('history')->nullable();
            $table->text('case_notes')->nullable();
        });
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('icon')->default('wrench');
            $table->text('photo')->nullable();
        });
        Schema::create('favorites', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->primary(['user_id', 'service_id']);
        });
        Schema::table('provider_applications', function (Blueprint $table) {
            $table->json('listing')->nullable();
        });
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->text('body');
            $table->timestamps();
            $table->unique(['user_id', 'service_id']);
        });
        foreach (['review_likes', 'review_replies'] as $name) {
            Schema::create($name, function (Blueprint $table) use ($name) {
                $table->id();
                $table->foreignId('review_id')->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                if ($name === 'review_replies') {
                    $table->text('body');
                    $table->timestamps();
                } else {
                    $table->unique(['review_id', 'user_id']);
                }
            });
        }
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->foreignId('customer_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->text('body');
            $table->timestamps();
            $table->index(['customer_id', 'service_id', 'id']);
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('provider_applications', 'service_category')) {
            Schema::table('provider_applications', fn (Blueprint $table) => $table->dropColumn('listing'));
        } else {
            Schema::dropIfExists('provider_applications');
        }
        foreach (['messages', 'review_replies', 'review_likes', 'reviews', 'favorites', 'categories'] as $name) {
            Schema::dropIfExists($name);
        }
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['snapshot', 'history', 'case_notes']);
        });
        Schema::table('services', function (Blueprint $table) {
            $table->dropConstrainedForeignId('provider_id');
            $table->dropColumn(['provider', 'photo', 'avatar', 'experience', 'response_minutes', 'languages', 'areas']);
        });
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('profile');
        });
    }
};
