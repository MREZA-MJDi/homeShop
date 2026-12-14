<?php

namespace Database\Seeders;

use App\Models\StorefrontSection;
use App\Models\StorefrontTestimonial;
use Database\Seeders\Concerns\SeedsMissingRecords;
use Illuminate\Database\Seeder;

class StorefrontHomeSeeder extends Seeder
{
    use SeedsMissingRecords;

    public function run(): void
    {
        $sectionRows = [
            ['section_key'=>'hero','eyebrow'=>'برای خانه‌ای که دوستش دارید','title'=>'انتخاب‌های سنجیده،','description'=>'از ابزارهای آشپزی تا لوازم برقی و جزئیات دکور؛ برای هر گوشه‌ی خانه انتخاب‌هایی کاربردی، خوش‌ساخت و ماندگار پیدا کنید.','sort_order'=>1,'content'=>['headline_emphasis'=>'خانه‌ای دلنشین‌تر','primary_label'=>'دیدن محصولات','secondary_label'=>'کاوش دسته‌بندی‌ها','note'=>'کیفیت انتخاب، در جزئیات پیداست']],
            ['section_key'=>'trust','eyebrow'=>'تجربه‌ی خرید رزهوم','title'=>'خریدی روشن و آسوده','description'=>'از انتخاب تا تحویل، اطلاعات روشن و همراهی قابل اتکا.','sort_order'=>2,'content'=>['items'=>[
                ['icon'=>'truck','title'=>'ارسال سراسری','description'=>'تعرفه‌ی شفاف پیش از ثبت سفارش'],['icon'=>'shield-check','title'=>'خرید مطمئن','description'=>'جزئیات روشن برای هر انتخاب'],['icon'=>'headset','title'=>'پشتیبانی پاسخ‌گو','description'=>'همراهی در مسیر خرید'],['icon'=>'box','title'=>'بسته‌بندی دقیق','description'=>'آماده‌سازی با دقت و توجه']
            ]]],
            ['section_key'=>'categories','eyebrow'=>'مجموعه‌های رزهوم','title'=>'برای هر گوشه‌ی خانه، انتخابی هست','description'=>'دسته‌ی موردنظرت را پیدا کن و با خیال راحت انتخابت را کامل کن.','sort_order'=>3,'content'=>[]],
            ['section_key'=>'campaigns','eyebrow'=>'فرصت‌های منتخب','title'=>'خرید هوشمندانه، با پیشنهادهای تازه','description'=>'مجموعه‌های منتخب برای به‌روزرسانی خانه و آشپزخانه؛ با انتخاب‌هایی کاربردی و چشم‌نواز.','sort_order'=>4,'content'=>['cards'=>[
                ['label'=>'لوازم کاربردی روزمره','title'=>'آشپزی راحت‌تر، هر روز لذت‌بخش‌تر','description'=>'ابزارهایی برای آماده‌سازی ساده‌تر و لذت بیشتر در آشپزخانه.','button'=>'دیدن مجموعه','category'=>'kitchen','theme'=>'teal','art'=>'pot'],
                ['label'=>'زیبایی در جزئیات','title'=>'میزهایی برای لحظه‌های به‌یادماندنی','description'=>'ظروف و اکسسوری‌هایی برای پذیرایی با سلیقه‌ی شخصی.','button'=>'کشف مجموعه','category'=>'dining','theme'=>'rose','art'=>'plate']
            ]]],
            ['section_key'=>'story','eyebrow'=>'نگاه رزهوم به انتخاب','title'=>'کیفیت خوب، در جزئیات خودش را نشان می‌دهد','description'=>'یک انتخاب خوب فقط ظاهر زیبا نیست؛ از جنس و کارایی تا نگهداری و تجربه‌ی روزمره را در بر می‌گیرد.','sort_order'=>5,'content'=>['steps'=>[
                ['number'=>'۰۱','title'=>'طراحی برای زندگی واقعی','description'=>'فرم و اندازه باید با فضای خانه و عادت‌های روزمره هماهنگ باشد.','tag'=>'فرم و تناسب'],
                ['number'=>'۰۲','title'=>'متریال و ساخت را بشناسید','description'=>'جنس، اتصالات و دستورالعمل نگهداری، معیارهای مهم‌تری از ظاهر تنها هستند.','tag'=>'جنس و ساخت'],
                ['number'=>'۰۳','title'=>'انتخابی که هر روز به کار می‌آید','description'=>'محصول مناسب، کاری را ساده‌تر می‌کند و به‌جای شلوغ‌کردن فضا، به آن نظم می‌دهد.','tag'=>'کارایی روزانه']
            ],'button'=>'دیدن محصولات منتخب','note'=>'راهنمای انتخاب رزهوم'] ],
            ['section_key'=>'featured','eyebrow'=>'پیشنهادهای محبوب','title'=>'انتخاب‌هایی که ارزش دیدن دارند','description'=>'ترکیبی از کیفیت، کاربرد و طراحی برای زندگی روزمره.','sort_order'=>6,'content'=>[]],
            ['section_key'=>'deal','eyebrow'=>'انتخابی برای امروز','title'=>'یک انتخاب کوچک، تغییری بزرگ در خانه','description'=>'گاهی یک وسیله‌ی درست، تجربه‌ی هر روز خانه را بهتر می‌کند. مجموعه‌های کاربردی را کشف کن.','sort_order'=>7,'content'=>['button'=>'کشف محصولات']],
            ['section_key'=>'editorial','eyebrow'=>'زندگی با سلیقه‌ی خودت','title'=>'الهام‌هایی برای خانه‌ی دلخواه','description'=>'ایده‌های ساده و کاربردی برای آشپزخانه و لحظه‌های پذیرایی.','sort_order'=>8,'content'=>['cards'=>[
                ['label'=>'راهنمای انتخاب','title'=>'آشپزخانه‌ای که کارها را ساده‌تر می‌کند','description'=>'ابزار درست، آماده‌سازی غذا را سریع‌تر و لذت‌بخش‌تر می‌کند.','link'=>'انتخاب لوازم آشپزخانه','category'=>'kitchen','theme'=>'teal'],
                ['label'=>'زیبایی در جزئیات','title'=>'میزهایی برای دورهمی‌های به‌یادماندنی','description'=>'ظروفی خوش‌ساخت که سادگی را به سلیقه تبدیل می‌کنند.','link'=>'دیدن ظروف و پذیرایی','category'=>'dining','theme'=>'rose']
            ]]],
            ['section_key'=>'testimonials','eyebrow'=>'بازخوردهای نمونه','title'=>'تجربه‌ی خرید، بخشی از کیفیت محصول است.','description'=>'این دیدگاه‌ها برای پیش‌نمایش رابط کاربری درج شده‌اند و نظر خریداران واقعی نیستند.','sort_order'=>9,'content'=>[]],
            ['section_key'=>'latest_articles','eyebrow'=>'مجله‌ی خانه','title'=>'ایده‌هایی که به کار خانه می‌آیند','description'=>'راهنماهای کوتاه برای انتخاب آگاهانه‌تر و استفاده‌ی بهتر از وسایل خانه.','sort_order'=>10,'content'=>['button'=>'رفتن به مجله']],
            ['section_key'=>'newsletter','eyebrow'=>'خبرهای خوب برای خانه','title'=>'تازه‌های خانه را زودتر ببین','description'=>'برای دریافت پیشنهادهای منتخب و معرفی محصولات جدید، عضو خبرنامه‌ی رزهوم شو.','sort_order'=>11,'content'=>['button'=>'عضویت در خبرنامه']],
        ];
        foreach ($sectionRows as $section) {
            $record = StorefrontSection::query()->firstOrNew(['section_key' => $section['section_key']]);
            $this->createWhenMissing($record, $section + ['is_active' => true]);
        }

        $testimonials = [
            ['customer_name'=>'کاربر نمونه ۰۱','customer_label'=>'سفارش نمونه · لوازم آشپزخانه','body'=>'چیدمان صفحه‌ی محصول و نمایش مشخصات باعث می‌شود قبل از انتخاب، جزئیات را راحت‌تر بررسی کنم.','rating'=>5],
            ['customer_name'=>'کاربر نمونه ۰۲','customer_label'=>'سفارش نمونه · ظروف پذیرایی','body'=>'ترکیب رنگ و طراحی ظروف برای یک میز ساده و مرتب ایده‌ی خوبی به من داد.','rating'=>5],
            ['customer_name'=>'کاربر نمونه ۰۳','customer_label'=>'سفارش نمونه · لوازم برقی','body'=>'توضیح ویژگی‌ها و مشخصات فنی در کنار قیمت، مقایسه‌ی گزینه‌ها را ساده‌تر می‌کند.','rating'=>4],
            ['customer_name'=>'کاربر نمونه ۰۴','customer_label'=>'سفارش نمونه · خانه و دکور','body'=>'دسته‌بندی‌ها کمک می‌کنند سریع‌تر به چیزی که برای فضای خانه لازم دارم برسم.','rating'=>5],
        ];
        foreach ($testimonials as $index => $testimonial) {
            $record = StorefrontTestimonial::query()->firstOrNew(['customer_name' => $testimonial['customer_name']]);
            $this->createWhenMissing($record, $testimonial + ['sort_order'=>$index+1, 'is_active'=>true, 'is_demo'=>true]);
        }
    }
}
