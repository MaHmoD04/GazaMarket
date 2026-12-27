<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('username', 30)->nullable()->unique();
            $t->boolean('is_owner')->default(false);
            $t->text('permissions')->nullable();
        });

        Schema::table('delivery_providers', function (Blueprint $t) {
            $t->decimal('delivery_price', 10, 2)->nullable();
            $t->string('rejection_reason', 500)->nullable();
        });

        Schema::create('ads', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('title', 100);
            $t->string('image_path');
            $t->string('link', 500)->nullable();
            $t->string('placement', 30);
            $t->boolean('is_active')->default(true);
            $t->timestamps();
            $t->index(['placement', 'is_active']);
        });

        Schema::create('settings', function (Blueprint $t) {
            $t->string('key', 50)->primary();
            $t->text('value')->nullable();
        });

        Schema::create('delivery_requests', function (Blueprint $t) {
            $t->id();
            $t->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $t->string('product_title');
            $t->foreignId('buyer_id')->constrained('users')->cascadeOnDelete();
            $t->foreignId('delivery_provider_id')->constrained()->cascadeOnDelete();
            $t->decimal('price', 10, 2)->nullable();
            $t->string('phone', 20);
            $t->string('address', 300);
            $t->string('note', 500)->nullable();
            $t->string('status', 20)->default('pending')->index();
            $t->boolean('provider_seen')->default(false);
            $t->timestamps();
        });

        // الحسابات القديمة: اسم مستخدم تلقائي، وأول أدمن هو الأساسي، والباقي يحتفظون بكل الصلاحيات
        foreach (DB::table('users')->whereNull('username')->pluck('id') as $id) {
            DB::table('users')->where('id', $id)->update(['username' => 'user'.$id]);
        }
        DB::table('users')->where('role', 'admin')->update(['permissions' => json_encode(['approve', 'delete', 'ads', 'delivery'])]);
        if ($first = DB::table('users')->where('role', 'admin')->min('id')) {
            DB::table('users')->where('id', $first)->update(['is_owner' => true]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('delivery_requests');
        Schema::dropIfExists('settings');
        Schema::dropIfExists('ads');
        Schema::table('delivery_providers', fn (Blueprint $t) => $t->dropColumn(['delivery_price', 'rejection_reason']));
        Schema::table('users', fn (Blueprint $t) => $t->dropUnique(['username']));
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['username', 'is_owner', 'permissions']));
    }
};
