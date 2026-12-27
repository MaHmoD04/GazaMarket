<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::table('delivery_offers', function (Blueprint $table) {
        $table->boolean('seller_seen')->default(false);
        $table->boolean('delivery_seen')->default(true);
    });
}

public function down(): void
{
    Schema::table('delivery_offers', function (Blueprint $table) {
        $table->dropColumn(['seller_seen', 'delivery_seen']);
    });
}
};
