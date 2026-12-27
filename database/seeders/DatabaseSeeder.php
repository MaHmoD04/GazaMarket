<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

/** آمن للتشغيل أكثر من مرة: لا يضيف إلا ما ينقص. */
class DatabaseSeeder extends Seeder
{
    private const CATEGORIES = [
        'electronics' => 'إلكترونيات',
        'home' => 'أثاث ومنزل',
        'fashion' => 'ملابس وأزياء',
        'vehicles' => 'مركبات ودراجات',
        'energy' => 'طاقة وبطاريات',
        'books' => 'كتب وقرطاسية',
        'other' => 'أخرى',
    ];

    public function run(): void
    {
        if (! Category::exists()) {
            foreach (self::CATEGORIES as $slug => $name) {
                Category::create(['name_ar' => $name, 'name_en' => ucfirst($slug), 'slug' => $slug, 'is_active' => true]);
            }
        }

        $owner = config('market.owner');
        if (User::where('role', 'admin')->where('is_owner', true)->exists()) {
            return;
        }
        if (! $owner['password']) {
            $this->command?->warn('OWNER_PASSWORD is empty in .env, so no owner admin was created.');

            return;
        }
        (new User)->forceFill([...$owner, 'role' => 'admin', 'is_owner' => true, 'email_verified_at' => now()])->save();
    }
}
