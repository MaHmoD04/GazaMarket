<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** فهارس لكل استعلام يتكرر في الموقع، حتى تبقى الصفحات سريعة مع كثرة المستخدمين والمنتجات. */
return new class extends Migration
{
    private const INDEXES = [
        'products' => [
            'products_latest_idx' => ['status', 'created_at'],
            'products_category_idx' => ['status', 'category_id', 'created_at'],
            'products_city_idx' => ['status', 'city', 'created_at'],
            'products_type_idx' => ['status', 'sale_type', 'created_at'],
            'products_price_idx' => ['status', 'price'],
            'products_popular_idx' => ['status', 'views_count'],
            'products_owner_idx' => ['user_id', 'created_at'],
        ],
        'bids' => [
            'bids_highest_idx' => ['auction_id', 'amount'],
            'bids_bidder_idx' => ['user_id', 'auction_id', 'amount'],
            'bids_unseen_idx' => ['auction_id', 'seller_seen'],
        ],
        'delivery_providers' => [
            'providers_listing_idx' => ['is_verified', 'is_available', 'average_rating'],
        ],
        'delivery_offers' => [
            'offers_product_idx' => ['product_id', 'status', 'seller_seen'],
        ],
        'delivery_requests' => [
            'requests_unseen_idx' => ['delivery_provider_id', 'provider_seen'],
        ],
        'reports' => [
            'reports_status_idx' => ['status', 'created_at'],
        ],
    ];

    public function up(): void
    {
        $mysql = in_array(DB::getDriverName(), ['mysql', 'mariadb'], true);
        if ($mysql) {
            // قاعدة قديمة على WAMP قد تكون جداولها MyISAM
            foreach (Schema::getTables(DB::getDatabaseName()) as $table) {
                if (strcasecmp((string) $table['engine'], 'MyISAM') === 0) {
                    DB::statement("ALTER TABLE `{$table['name']}` ENGINE=InnoDB");
                }
            }
        }

        foreach (self::INDEXES as $table => $indexes) {
            foreach ($indexes as $name => $columns) {
                if (! Schema::hasIndex($table, $name)) {
                    Schema::table($table, fn (Blueprint $t) => $t->index($columns, $name));
                }
            }
        }

        // فهرس نصي للبحث في المنتجات
        if ($mysql && ! Schema::hasIndex('products', 'products_search_idx')) {
            // بدون هذا يتجاهل الفهرس كلمات إنجليزية شائعة، فلا يجد البحث المنتج الذي يحتويها
            DB::statement('SET SESSION innodb_ft_enable_stopword = 0');
            Schema::table('products', fn (Blueprint $t) => $t->fullText(['title', 'description'], 'products_search_idx'));
        }
    }

    /** الفهارس لا تغيّر البيانات، وMySQL يستخدم بعضها للعلاقات بين الجداول فلا يسمح بحذفها. */
    public function down(): void {}
};
