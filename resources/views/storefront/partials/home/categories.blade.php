@php
    $fallbackCategories = [
        ['name' => 'لوازم آشپزخانه', 'slug' => 'kitchen', 'icon' => 'kitchen'],
        ['name' => 'لوازم برقی', 'slug' => 'appliances', 'icon' => 'appliances'],
        ['name' => 'نظافت و خانه‌داری', 'slug' => 'cleaning', 'icon' => 'cleaning'],
        ['name' => 'خانه و دکور', 'slug' => 'home-decor', 'icon' => 'sofa'],
        ['name' => 'ظروف و پذیرایی', 'slug' => 'dining', 'icon' => 'plates'],
        ['name' => 'لوازم شخصی', 'slug' => 'personal', 'icon' => 'personal'],
    ];
    $categoryList = (!empty($categories) && count($categories)) ? $categories : $fallbackCategories;
@endphp
<section class="av-section" id="categories" tabindex="-1">
    <div class="av-container">
        <x-storefront.section-heading title="برای هر گوشه‌ی خانه، انتخابی هست" description="دسته‌ی موردنظرت را پیدا کن و محصولات مرتبط را یک‌جا ببین." :link="url('/categories')" link-label="همه دسته‌ها" />
        <div class="av-category-grid">
            @foreach($categoryList as $index => $category)
                <x-storefront.category-card :category="$category" :index="$index + 1" />
            @endforeach
        </div>
    </div>
</section>
