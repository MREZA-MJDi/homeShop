<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Carbon\Carbon;
use Database\Seeders\Concerns\SeedsMissingRecords;
use Illuminate\Database\Seeder;

class StorefrontCatalogSeeder extends Seeder
{
    use SeedsMissingRecords;

    public function run(): void
    {
        $categories = [
            ['name' => 'لوازم آشپزخانه', 'slug' => 'kitchen', 'icon' => 'kitchen', 'description' => 'ابزار و تجهیزات کاربردی برای آشپزی روزمره.', 'sort_order' => 1],
            ['name' => 'لوازم برقی', 'slug' => 'appliances', 'icon' => 'appliances', 'description' => 'لوازم برقی کوچک برای آماده‌سازی آسان‌تر.', 'sort_order' => 2],
            ['name' => 'نظافت و خانه‌داری', 'slug' => 'cleaning', 'icon' => 'cleaning', 'description' => 'ابزارهایی برای خانه‌ای مرتب و دلپذیر.', 'sort_order' => 3],
            ['name' => 'خانه و دکور', 'slug' => 'home-decor', 'icon' => 'sofa', 'description' => 'جزئیات کوچک برای ساختن فضای دلخواه.', 'sort_order' => 4],
            ['name' => 'ظروف و پذیرایی', 'slug' => 'dining', 'icon' => 'plates', 'description' => 'ظروف و اکسسوری‌هایی برای دورهمی‌ها.', 'sort_order' => 5],
            ['name' => 'لوازم شخصی', 'slug' => 'personal', 'icon' => 'personal', 'description' => 'انتخاب‌های کاربردی برای مراقبت روزمره.', 'sort_order' => 6],
        ];

        foreach ($categories as $category) {
            $record = Category::query()->firstOrNew(['slug' => $category['slug']]);
            if (!$record->exists) {
                $this->createWhenMissing($record, $category + ['is_active' => true]);
            } elseif (blank($record->description)) {
                $record->description = $category['description'];
                $record->save();
            }
        }
        $categoryIds = Category::query()->whereIn('slug', array_column($categories, 'slug'))->pluck('id', 'slug');

        $brands = [
            ['name' => 'آوند سلکت', 'slug' => 'avand-select', 'description' => 'مجموعه‌ای از انتخاب‌های کاربردی با تمرکز بر طراحی و استفاده روزمره.'],
            ['name' => 'نورا هوم', 'slug' => 'nora-home', 'description' => 'لوازم خانه با زبان طراحی ساده و آرام.'],
            ['name' => 'لوما کیچن', 'slug' => 'luma-kitchen', 'description' => 'ابزار آشپزخانه برای آماده‌سازی آسان‌تر.'],
            ['name' => 'سوما لیوینگ', 'slug' => 'soma-living', 'description' => 'جزئیات و اکسسوری‌های خانه و پذیرایی.'],
        ];
        foreach ($brands as $brand) {
            $record = Brand::query()->firstOrNew(['slug' => $brand['slug']]);
            $this->createWhenMissing($record, $brand + ['is_active' => true]);
        }
        $brandIds = Brand::query()->whereIn('slug', array_column($brands, 'slug'))->pluck('id', 'slug');

        $productRows = [
            ['slug'=>'avand-classic-pot-set-8','sku'=>'AV-POT-008','name'=>'سرویس قابلمه استیل کلاسیک ۸ پارچه','category'=>'kitchen','brand'=>'avand-select','art'=>'pot-set','price'=>4850000,'compare'=>5490000,'stock'=>18,'featured'=>true,'days'=>2,'short'=>'ترکیب قابلمه‌های کاربردی با بدنه‌ی استیل و فرم ساده برای استفاده‌ی روزمره.','highlights'=>['بدنه‌ی استیل چندلایه','دستگیره‌های مقاوم و خوش‌دست','مناسب پخت‌وپز روزمره'],'specs'=>[['label'=>'تعداد پارچه','value'=>'۸ پارچه'],['label'=>'جنس بدنه','value'=>'استیل'],['label'=>'کاربری','value'=>'پخت‌وپز روزمره']],'variants'=>[['id'=>'steel','label'=>'استیل براق'],['id'=>'matte','label'=>'استیل مات']]],
            ['slug'=>'luma-electric-kettle-17','sku'=>'LU-KET-017','name'=>'کتری برقی استیل ۱.۷ لیتری','category'=>'appliances','brand'=>'luma-kitchen','art'=>'kettle','price'=>1890000,'compare'=>2190000,'stock'=>26,'featured'=>true,'days'=>4,'short'=>'کتری برقی خوش‌فرم با ظرفیت مناسب برای استفاده‌ی روزانه.','highlights'=>['ظرفیت ۱.۷ لیتر','بدنه‌ی استیل','خاموشی خودکار پس از جوش آمدن'],'specs'=>[['label'=>'ظرفیت','value'=>'۱.۷ لیتر'],['label'=>'توان','value'=>'۱۸۰۰ وات'],['label'=>'جنس','value'=>'استیل']],'variants'=>[['id'=>'silver','label'=>'نقره‌ای']]],
            ['slug'=>'nora-air-fryer-6l','sku'=>'NO-AIR-006','name'=>'سرخ‌کن بدون روغن نورا ۶ لیتری','category'=>'appliances','brand'=>'nora-home','art'=>'air-fryer','price'=>5290000,'compare'=>5890000,'stock'=>11,'featured'=>true,'days'=>1,'short'=>'محفظه‌ی جادار و کنترل ساده برای آماده‌سازی غذا با روغن کمتر.','highlights'=>['ظرفیت ۶ لیتر','پنل کنترل لمسی','سبد جداشونده برای شست‌وشوی آسان'],'specs'=>[['label'=>'ظرفیت','value'=>'۶ لیتر'],['label'=>'توان','value'=>'۱۵۰۰ وات'],['label'=>'کنترل','value'=>'لمسی']],'variants'=>[['id'=>'black','label'=>'مشکی']]],
            ['slug'=>'luma-glass-blender','sku'=>'LU-BLD-004','name'=>'مخلوط‌کن پارچ شیشه‌ای لوما','category'=>'appliances','brand'=>'luma-kitchen','art'=>'blender','price'=>2790000,'compare'=>null,'stock'=>14,'featured'=>true,'days'=>6,'short'=>'پارچ شیشه‌ای و طراحی جمع‌وجور برای نوشیدنی‌ها و ترکیب مواد غذایی.','highlights'=>['پارچ شیشه‌ای مقاوم','تنظیم چندسرعته','پایه‌ی ضدلغزش'],'specs'=>[['label'=>'ظرفیت پارچ','value'=>'۱.۵ لیتر'],['label'=>'توان','value'=>'۶۰۰ وات'],['label'=>'جنس پارچ','value'=>'شیشه']],'variants'=>[['id'=>'smoke','label'=>'دودی']]],
            ['slug'=>'soma-dinner-set-12','sku'=>'SO-DIN-012','name'=>'سرویس غذاخوری سرامیکی ۱۲ پارچه','category'=>'dining','brand'=>'soma-living','art'=>'dinner-set','price'=>3450000,'compare'=>3890000,'stock'=>9,'featured'=>true,'days'=>5,'short'=>'چیدمان سرامیکی با رنگ آرام برای میزهای روزمره و مهمانی‌های کوچک.','highlights'=>['سرامیک لعاب‌دار','فرم مینیمال','مناسب سرو روزانه'],'specs'=>[['label'=>'تعداد','value'=>'۱۲ پارچه'],['label'=>'جنس','value'=>'سرامیک'],['label'=>'رنگ','value'=>'کرم و رز']],'variants'=>[['id'=>'cream','label'=>'کرم'],['id'=>'sage','label'=>'سبز سدری']]],
            ['slug'=>'soma-tea-set-6','sku'=>'SO-TEA-006','name'=>'ست چای‌خوری سرامیکی ۶ نفره','category'=>'dining','brand'=>'soma-living','art'=>'tea-set','price'=>2280000,'compare'=>null,'stock'=>16,'featured'=>true,'days'=>8,'short'=>'ست چای‌خوری با فرم نرم و رنگ گرم برای لحظه‌های دورهمی.','highlights'=>['مناسب ۶ نفر','لعاب براق','طراحی هماهنگ فنجان و قوری'],'specs'=>[['label'=>'تعداد','value'=>'۶ نفره'],['label'=>'جنس','value'=>'سرامیک'],['label'=>'رنگ','value'=>'سفید گرم']],'variants'=>[['id'=>'ivory','label'=>'سفید گرم']]],
            ['slug'=>'avand-cutlery-set-24','sku'=>'AV-CUT-024','name'=>'ست قاشق و چنگال استیل ۲۴ پارچه','category'=>'dining','brand'=>'avand-select','art'=>'cutlery','price'=>1590000,'compare'=>1790000,'stock'=>31,'featured'=>false,'days'=>10,'short'=>'ست ساده و کاربردی برای میز غذاخوری روزانه.','highlights'=>['۲۴ پارچه','سطح پرداخت‌شده','فرم ساده و خوش‌دست'],'specs'=>[['label'=>'تعداد','value'=>'۲۴ پارچه'],['label'=>'جنس','value'=>'استیل'],['label'=>'مناسب','value'=>'۶ نفر']],'variants'=>[['id'=>'silver','label'=>'نقره‌ای']]],
            ['slug'=>'nora-cordless-vacuum','sku'=>'NO-VAC-003','name'=>'جارو شارژی ایستاده نورا','category'=>'cleaning','brand'=>'nora-home','art'=>'vacuum','price'=>4190000,'compare'=>4690000,'stock'=>7,'featured'=>true,'days'=>3,'short'=>'طراحی سبک و بدون سیم برای نظافت سریع بخش‌های مختلف خانه.','highlights'=>['طراحی ایستاده','مخزن قابل تخلیه','مناسب نظافت روزمره'],'specs'=>[['label'=>'نوع','value'=>'شارژی'],['label'=>'زمان کارکرد','value'=>'تا ۳۵ دقیقه'],['label'=>'فیلتر','value'=>'چندمرحله‌ای']],'variants'=>[['id'=>'graphite','label'=>'ذغالی']]],
            ['slug'=>'luma-two-slice-toaster','sku'=>'LU-TST-002','name'=>'توستر نان دو درگاه لوما','category'=>'appliances','brand'=>'luma-kitchen','art'=>'toaster','price'=>1390000,'compare'=>null,'stock'=>22,'featured'=>false,'days'=>12,'short'=>'توستر جمع‌وجور با تنظیم درجه برشته‌شدن برای صبحانه‌های سریع.','highlights'=>['دو درگاه نان','تنظیم درجه برشته‌شدن','سینی جمع‌آوری خرده‌نان'],'specs'=>[['label'=>'تعداد درگاه','value'=>'۲'],['label'=>'توان','value'=>'۸۰۰ وات'],['label'=>'رنگ','value'=>'کرم']],'variants'=>[['id'=>'cream','label'=>'کرم']]],
            ['slug'=>'nora-glass-storage-set','sku'=>'NO-STO-005','name'=>'ست ظروف نگهداری شیشه‌ای ۵ عددی','category'=>'kitchen','brand'=>'nora-home','art'=>'storage','price'=>1190000,'compare'=>1390000,'stock'=>34,'featured'=>false,'days'=>14,'short'=>'ظروف شیشه‌ای درب‌دار برای نظم بهتر کابینت و نگهداری مواد غذایی.','highlights'=>['۵ اندازه‌ی کاربردی','بدنه‌ی شیشه‌ای','درب‌های هماهنگ'],'specs'=>[['label'=>'تعداد','value'=>'۵ عدد'],['label'=>'جنس بدنه','value'=>'شیشه'],['label'=>'کاربرد','value'=>'نگهداری مواد غذایی']],'variants'=>[['id'=>'clear','label'=>'شفاف']]],
            ['slug'=>'avand-clean-mop-set','sku'=>'AV-MOP-001','name'=>'ست زمین‌شوی چرخشی آوند','category'=>'cleaning','brand'=>'avand-select','art'=>'mop','price'=>1780000,'compare'=>null,'stock'=>13,'featured'=>false,'days'=>9,'short'=>'ست نظافت با دسته‌ی بلند و سطل جمع‌وجور برای استفاده‌ی خانگی.','highlights'=>['دسته‌ی قابل تنظیم','سطل آب‌گیر','سری قابل شست‌وشو'],'specs'=>[['label'=>'اقلام','value'=>'سطل و زمین‌شوی'],['label'=>'جنس دسته','value'=>'استیل'],['label'=>'رنگ','value'=>'سبز سدری']],'variants'=>[['id'=>'sage','label'=>'سبز سدری']]],
            ['slug'=>'soma-wood-serving-board','sku'=>'SO-BRD-001','name'=>'تخته سرو چوبی دسته‌دار سوما','category'=>'home-decor','brand'=>'soma-living','art'=>'board','price'=>890000,'compare'=>null,'stock'=>28,'featured'=>true,'days'=>7,'short'=>'تخته‌ی سرو با بافت طبیعی چوب برای پذیرایی و آماده‌سازی سبک.','highlights'=>['چوب با پرداخت نرم','دسته‌ی یکپارچه','مناسب سرو و چیدمان'],'specs'=>[['label'=>'جنس','value'=>'چوب'],['label'=>'کاربرد','value'=>'سرو و پذیرایی'],['label'=>'نگهداری','value'=>'شست‌وشوی دستی و خشک‌کردن فوری']],'variants'=>[['id'=>'natural','label'=>'چوب طبیعی']]],
        ];

        foreach ($productRows as $row) {
            $product = [
                'category_id' => $categoryIds[$row['category']],
                'brand_id' => $brandIds[$row['brand']],
                'name' => $row['name'],
                'sku' => $row['sku'],
                'short_description' => $row['short'],
                'description_html' => '<p>'.e($row['short']).'</p><h2>طراحی برای استفاده‌ی روزمره</h2><p>این محصول در نسخه‌ی نمایشی فروشگاه آوند قرار گرفته تا چیدمان صفحه‌ی محصول، مشخصات، ویژگی‌ها و مسیر خرید قابل بررسی باشد. مشخصات و قیمت را پیش از انتشار نهایی با اطلاعات تأمین‌کننده تطبیق دهید.</p><h3>نکته‌ی نگهداری</h3><p>برای افزایش عمر محصول، دستورالعمل نگهداری سازنده و شرایط شست‌وشوی درج‌شده روی بسته‌بندی را رعایت کنید.</p>',
                'image_path' => 'storefront/demo/products/'.$row['art'].'.svg',
                'gallery' => ['storefront/demo/products/'.$row['art'].'.svg'],
                'highlights' => $row['highlights'],
                'variants' => $row['variants'],
                'specifications' => $row['specs'],
                'price' => $row['price'],
                'compare_at_price' => $row['compare'],
                'stock' => $row['stock'],
                'is_featured' => $row['featured'],
                'is_active' => true,
                'published_at' => Carbon::now()->subDays($row['days']),
            ];
            $record = Product::query()->firstOrNew(['slug' => $row['slug']]);
            $this->createWhenMissing($record, $product);
        }
    }
}
