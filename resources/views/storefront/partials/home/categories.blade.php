<section class="av-section" id="categories" tabindex="-1">
    <div class="av-container">
        <x-storefront.section-heading eyebrow="مجموعه‌های آوند" title="برای هر گوشه‌ی خانه، انتخابی هست" description="دسته‌ی موردنظرت را پیدا کن و با خیال راحت انتخابت را کامل کن." :link="url('/categories')" link-label="مشاهده‌ی همه دسته‌ها" />
        @if(!empty($categories) && count($categories))
            <div class="av-category-grid">
                @foreach($categories as $index => $category)
                    <x-storefront.category-card :category="$category" :index="$index + 1" />
                @endforeach
            </div>
        @else
            <div class="av-category-grid">
                @foreach([
                    ['name' => 'لوازم آشپزخانه', 'slug' => 'kitchen', 'icon' => 'kitchen'],
                    ['name' => 'لوازم برقی', 'slug' => 'appliances', 'icon' => 'appliances'],
                    ['name' => 'نظافت و خانه‌داری', 'slug' => 'cleaning', 'icon' => 'cleaning'],
                    ['name' => 'خانه و دکور', 'slug' => 'home-decor', 'icon' => 'sofa'],
                    ['name' => 'ظروف و پذیرایی', 'slug' => 'dining', 'icon' => 'plates'],
                    ['name' => 'لوازم شخصی', 'slug' => 'personal', 'icon' => 'personal'],
                ] as $index => $category)
                    <x-storefront.category-card :category="$category" :index="$index + 1" />
                @endforeach
            </div>
        @endif
    </div>
</section>
