<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * الجداول الأساسية للموقع. كل جدول يُنشأ فقط إذا لم يكن موجودًا،
 * فالملف آمن على قاعدة MySQL القديمة التي أُنشئت جداولها يدويًا.
 */
return new class extends Migration
{
    public function up(): void
    {
        $userColumns = [
            'phone' => fn (Blueprint $t) => $t->string('phone', 20)->nullable(),
            'role' => fn (Blueprint $t) => $t->string('role', 20)->default('user')->index(),
            'avatar' => fn (Blueprint $t) => $t->string('avatar')->nullable(),
            'address' => fn (Blueprint $t) => $t->string('address')->nullable(),
            'city' => fn (Blueprint $t) => $t->string('city', 100)->nullable(),
            'is_active' => fn (Blueprint $t) => $t->boolean('is_active')->default(true),
        ];
        foreach ($userColumns as $name => $define) {
            if (! Schema::hasColumn('users', $name)) {
                Schema::table('users', $define);
            }
        }

        $this->createIfMissing('categories', function (Blueprint $t) {
            $t->id();
            $t->string('name_ar');
            $t->string('name_en')->nullable();
            $t->string('slug')->unique();
            $t->foreignId('parent_id')->nullable()->constrained('categories')->nullOnDelete();
            $t->string('icon')->nullable();
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });

        $this->createIfMissing('products', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('category_id')->constrained();
            $t->string('title');
            $t->string('slug')->unique();
            $t->text('description');
            $t->string('condition', 30);
            $t->decimal('price', 12, 2);
            $t->string('sale_type', 20)->default('fixed');
            $t->string('location', 150);
            $t->string('city', 100);
            $t->string('contact_phone', 20)->nullable();
            $t->string('status', 20)->default('pending')->index();
            $t->text('rejection_reason')->nullable();
            $t->unsignedInteger('views_count')->default(0);
            $t->boolean('is_featured')->default(false);
            $t->timestamps();
        });

        $this->createIfMissing('product_images', function (Blueprint $t) {
            $t->id();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->string('image_path');
            $t->boolean('is_primary')->default(false);
            $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
        });

        $this->createIfMissing('auctions', function (Blueprint $t) {
            $t->id();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->decimal('start_price', 12, 2);
            $t->decimal('current_price', 12, 2);
            $t->decimal('min_increment', 12, 2)->default(1);
            $t->dateTime('start_time');
            $t->dateTime('end_time');
            $t->foreignId('winner_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('status', 20)->default('active');
            $t->timestamps();
            $t->index(['status', 'end_time']);
        });

        $this->createIfMissing('bids', function (Blueprint $t) {
            $t->id();
            $t->foreignId('auction_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->decimal('amount', 12, 2);
            $t->timestamps();
        });

        $this->createIfMissing('delivery_providers', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $t->string('vehicle_type')->nullable();
            $t->text('coverage_areas')->nullable();
            $t->boolean('is_verified')->default(false);
            $t->boolean('is_available')->default(true);
            $t->decimal('average_rating', 3, 2)->default(0);
            $t->unsignedInteger('total_ratings')->default(0);
            $t->timestamps();
        });

        $this->createIfMissing('delivery_offers', function (Blueprint $t) {
            $t->id();
            $t->foreignId('delivery_provider_id')->constrained()->cascadeOnDelete();
            $t->foreignId('product_id')->constrained()->cascadeOnDelete();
            $t->decimal('price', 10, 2);
            $t->unsignedInteger('estimated_days')->nullable();
            $t->text('notes')->nullable();
            $t->string('status', 20)->default('pending');
            $t->timestamps();
        });

        $this->createIfMissing('ratings', function (Blueprint $t) {
            $t->id();
            $t->foreignId('from_user_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('to_user_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('delivery_offer_id')->nullable()->constrained()->nullOnDelete();
            $t->unsignedTinyInteger('score');
            $t->text('comment')->nullable();
            $t->string('type', 20)->nullable();
            $t->timestamps();
        });

        $this->createIfMissing('reports', function (Blueprint $t) {
            $t->id();
            $t->foreignId('reporter_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $t->foreignId('reported_user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('reason');
            $t->text('description')->nullable();
            $t->string('status', 20)->default('pending');
            $t->text('admin_notes')->nullable();
            $t->timestamps();
        });
    }

    private function createIfMissing(string $table, Closure $define): void
    {
        if (! Schema::hasTable($table)) {
            Schema::create($table, $define);
        }
    }

    /** لا نحذف شيئًا هنا: قد تكون الجداول أقدم من هذا الملف وفيها بيانات حقيقية. */
    public function down(): void {}
};
