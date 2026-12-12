<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Support\Storefront\ProductPresenter;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompareController extends Controller
{
    private const KEY = 'avand_storefront_compare';

    public function index(ProductPresenter $presenter): View
    {
        $ids = array_values(array_unique(array_map('intval', session()->get(self::KEY, []))));
        $models = Product::query()->published()->whereIn('id', $ids)->with(['category', 'brand'])
            ->withAvg('approvedReviews as rating', 'rating')->withCount('approvedReviews as reviews_count')->get();
        $products = $models->map(function (Product $model) use ($presenter) {
            $item = $presenter->card($model);
            $specs = collect($model->specifications ?? [])->filter(fn ($row) => is_array($row) && isset($row['label']))
                ->mapWithKeys(fn ($row) => [(string) $row['label'] => $row['value'] ?? '—'])->all();
            $item['specification_map'] = $specs;
            return $item;
        });
        $specificationLabels = $products->flatMap(fn ($product) => array_keys($product['specification_map'] ?? []))->unique()->mapWithKeys(fn ($label) => [$label => $label])->all();
        return view('storefront.compare.index', compact('products', 'specificationLabels'));
    }

    public function store(Request $request)
    {
        $data = $request->validate(['product_id' => ['required', 'integer', 'exists:products,id']]);
        Product::query()->published()->findOrFail($data['product_id']);
        $ids = array_values(array_unique(array_map('intval', session()->get(self::KEY, []))));
        if (!in_array((int) $data['product_id'], $ids, true)) {
            if (count($ids) >= 4) {
                return back()->with('error', 'حداکثر چهار محصول را می‌توانی با هم مقایسه کنی.');
            }
            $ids[] = (int) $data['product_id'];
        }
        session()->put(self::KEY, $ids);
        return back()->with('success', 'محصول به فهرست مقایسه اضافه شد.');
    }

    public function destroy(int $productId)
    {
        $ids = array_map('intval', session()->get(self::KEY, []));
        session()->put(self::KEY, array_values(array_diff($ids, [$productId])));
        return back()->with('success', 'محصول از مقایسه حذف شد.');
    }
}
