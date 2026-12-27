<?php

namespace App\Console\Commands;

use App\Models\Auction;
use App\Models\Product;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

/**
 * منتجات ومزادات للعرض والتجربة. تتبع حسابات تنتهي ببريد @demo.test فقط،
 * فإعادة التشغيل تجدد المزادات، و--remove يحذفها دون لمس بيانات المستخدمين الحقيقيين.
 */
class DemoData extends Command
{
    protected $signature = 'market:demo {--remove : حذف البيانات التجريبية فقط}';

    protected $description = 'إضافة منتجات ومزادات تجريبية أو تجديدها';

    private const PEOPLE = [
        'demo_ahmad' => ['أحمد سالم', 'Gaza'], 'demo_mariam' => ['مريم خالد', 'الوسطى'], 'demo_yousef' => ['يوسف نبيل', 'خان يونس'],
        'demo_lina' => ['لينا عمر', 'الشمال'], 'demo_omar' => ['عمر حسن', 'رفح'],
    ];

    /** صورة، بائع، فئة، عنوان، وصف، حالة، سعر، مدينة، مكان، ثم للمزاد: أقل زيادة وساعات متبقية وعدد المزايدات */
    private const PRODUCTS = [
        ['laptop', 0, 'إلكترونيات', 'لابتوب Dell للدراسة والبرمجة', "معالج i5 وذاكرة 8 جيجا وقرص SSD سعة 256.\nالبطارية تعمل حوالي 3 ساعات، والشاحن الأصلي معه.", 'used_good', 1150, 'Gaza', 'الرمال'],
        ['headphones', 1, 'إلكترونيات', 'سماعات بلوتوث لاسلكية', 'صوت واضح وعزل جيد، مع كيبل شحن. استعمال شهرين فقط.', 'used_like_new', 70, 'الوسطى', 'دير البلح'],
        ['table', 2, 'أثاث ومنزل', 'طاولة سفرة خشب مع كرسيين', 'خشب زان متين، عليها خدوش بسيطة من الاستعمال. الاستلام من المكان.', 'used_good', 480, 'خان يونس', 'وسط البلد'],
        ['lamp', 3, 'أثاث ومنزل', 'مصباح مكتب قابل للتعديل', 'ذراع متحركة وإضاءة دافئة مناسبة للدراسة.', 'new', 45, 'الشمال', 'جباليا'],
        ['jacket', 1, 'ملابس وأزياء', 'جاكيت شتوي رجالي مقاس L', 'مبطن ودافئ، ملبوس مرتين فقط. اللون كحلي.', 'used_like_new', 90, 'الوسطى', 'النصيرات'],
        ['shoes', 4, 'ملابس وأزياء', 'حذاء رياضي مقاس 42', 'جديد لم يُلبس، المقاس لم يناسبني.', 'new', 85, 'رفح', 'تل السلطان'],
        ['scooter', 0, 'مركبات ودراجات', 'سكوتر أطفال بعجلتين', 'مناسب من عمر 5 إلى 10 سنوات، والفرامل شغالة.', 'used_good', 75, 'Gaza', 'النصر'],
        ['battery', 2, 'طاقة وبطاريات', 'بطارية ليثيوم 12.8 فولت 100 أمبير', 'مناسبة لأنظمة الطاقة الشمسية المنزلية. يمكن فحصها قبل الشراء.', 'used_like_new', 780, 'خان يونس', 'القرارة'],
        ['books', 3, 'كتب وقرطاسية', 'كتب هندسة حاسوب للجامعة', 'أربعة كتب: برمجة، قواعد بيانات، شبكات، ورياضيات. الصفحات كاملة.', 'used_good', 55, 'الشمال', 'بيت لاهيا'],
        ['bag', 4, 'كتب وقرطاسية', 'حقيبة مدرسية بثلاث جيوب', 'قماش قوي وسحابات سليمة، تتسع للابتوب صغير.', 'new', 40, 'رفح', 'وسط البلد'],
        ['ball', 1, 'أخرى', 'كرة قدم مقاس 5', 'مناسبة للملاعب المعشبة، ومعها منفاخ يدوي.', 'used_like_new', 30, 'الوسطى', 'المغازي'],
        ['phone', 0, 'إلكترونيات', 'جوال سامسونج 128 جيجا', 'الشاشة سليمة والبطارية جيدة، مع علبته وشاحنه.', 'used_good', 500, 'Gaza', 'تل الهوا', 10, 20, 6],
        ['sofa', 3, 'أثاث ومنزل', 'كنبة ثلاثية لون أخضر', 'إسفنج مريح وقماش نظيف، مع مخدتين.', 'used_good', 600, 'الشمال', 'جباليا', 25, 74, 4],
        ['bicycle', 2, 'مركبات ودراجات', 'دراجة هوائية مقاس 26', 'سبع سرعات، والإطارات بحالة جيدة. فيها صيانة قريبة.', 'used_good', 250, 'خان يونس', 'بني سهيلا', 10, 47, 7],
        ['solar', 4, 'طاقة وبطاريات', 'لوح طاقة شمسية 550 واط', 'اللوح سليم دون كسور، ويمكن قياسه عند المعاينة.', 'used_like_new', 400, 'رفح', 'الشوكة', 20, 98, 5],
        ['camera', 1, 'إلكترونيات', 'كاميرا تصوير مع عدسة', 'مناسبة للمبتدئين، ومعها بطاريتان وحقيبة.', 'used_good', 900, 'الوسطى', 'دير البلح', 50, 122, 3],
        ['oud', 0, 'أخرى', 'عود خشبي صناعة يدوية', 'صوته دافئ والأوتار جديدة، مع حقيبة حفظ.', 'used_good', 300, 'Gaza', 'الشجاعية', 15, 146, 0],
    ];

    public function handle(): int
    {
        $people = User::where('email', 'like', '%@demo.test');
        Product::whereIn('user_id', (clone $people)->select('id'))->get()->each->remove();
        if ($this->option('remove')) {
            // سحب مزايداتهم من منتجات المستخدمين الحقيقيين قبل حذف الحسابات، حتى يعود السعر صحيحًا
            foreach ((clone $people)->get() as $user) {
                Auction::whereIn('id', $user->bids()->select('auction_id'))->get()->each->withdrawBids($user);
                $user->delete();
            }
            $this->info('تم حذف البيانات التجريبية.');

            return self::SUCCESS;
        }

        $users = [];
        foreach (self::PEOPLE as $username => [$name, $city]) {
            $users[] = User::firstOrCreate(['email' => "$username@demo.test"], [
                'name' => $name, 'username' => $username, 'city' => $city, 'phone' => '0590000000',
                // لا يدخل بها أحد إلا إذا وُضعت DEMO_PASSWORD في .env قبل أول تشغيل
                'password' => env('DEMO_PASSWORD') ?: Str::random(32), 'role' => 'user',
            ]);
        }
        $categories = DB::table('categories')->pluck('id', 'name_ar');
        File::ensureDirectoryExists(public_path('storage/products'));

        // الأقدم أولًا، والمزادات موزعة بين المنتجات
        foreach (self::PRODUCTS as $i => $row) {
            [$image, $seller, $category, $title, $description, $condition, $price, $city, $location] = $row;
            $path = "products/demo-$image.svg";
            File::copy(database_path("demo/$image.svg"), public_path("storage/$path"));
            $isAuction = isset($row[9]);
            $added = now()->subMinutes(35 + ($i * 7 % 17) * 95);

            DB::transaction(function () use ($row, $users, $seller, $categories, $category, $title, $description, $condition, $price, $city, $location, $path, $isAuction, $added) {
                $product = new Product([
                    'user_id' => $users[$seller]->id, 'category_id' => $categories[$category] ?? $categories->first(), 'title' => $title, 'description' => $description,
                    'condition' => $condition, 'price' => $price, 'sale_type' => $isAuction ? 'auction' : 'fixed', 'city' => $city, 'location' => $location,
                    'contact_phone' => '0590000000', 'status' => 'approved', 'views_count' => 12 + strlen($title) * 3 % 90,
                ]);
                $product->created_at = $added;
                $product->save();
                $product->images()->create(['image_path' => $path, 'is_primary' => true, 'sort_order' => 0]);
                if (! $isAuction) {
                    return;
                }

                [, , , , , , , , , $step, $hours, $count] = $row;
                $auction = Auction::create([
                    'product_id' => $product->id, 'start_price' => $price, 'current_price' => $price, 'min_increment' => $step,
                    'start_time' => $added, 'end_time' => now()->addHours($hours)->addMinutes($step * 2), 'status' => 'active',
                ]);
                $bidders = array_values(array_filter($users, fn ($u) => $u->id !== $product->user_id));
                $amount = $price;
                for ($n = 0; $n < $count; $n++) {
                    $amount += $step * (1 + $n % 3);
                    $bid = $auction->bids()->make(['user_id' => $bidders[$n % count($bidders)]->id, 'amount' => $amount]);
                    $bid->created_at = $added->copy()->addMinutes((int) ($added->diffInMinutes(now()) * ($n + 1) / ($count + 1)));
                    $bid->save();
                }
                $auction->update(['current_price' => $amount]);
            });
        }
        $this->info('تمت إضافة '.count(self::PRODUCTS).' إعلانًا تجريبيًا.');

        return self::SUCCESS;
    }
}
