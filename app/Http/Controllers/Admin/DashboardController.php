<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AuthorizesStoreAdmin;
use App\Http\Controllers\Controller;
use App\Models\CallbackRequest;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    use AuthorizesStoreAdmin;

    public function __invoke(Request $request): View
    {
        $this->authorizeStoreAdmin();

        $from = $request->date('from')?->startOfDay() ?? now()->subDays(29)->startOfDay();
        $to = $request->date('to')?->endOfDay() ?? now()->endOfDay();

        if ($from->greaterThan($to)) {
            [$from, $to] = [$to->copy()->startOfDay(), $from->copy()->endOfDay()];
        }

        $orders = Order::query()->whereBetween('created_at', [$from, $to]);
        $paidOrders = (clone $orders)->where('payment_status', 'paid');

        $sales = (int) (clone $paidOrders)->sum('total');
        $paidCount = (int) (clone $paidOrders)->count();

        $dailySales = (clone $paidOrders)
            ->selectRaw('DATE(created_at) as sales_day, SUM(total) as amount')
            ->groupBy('sales_day')
            ->orderBy('sales_day')
            ->get()
            ->mapWithKeys(fn ($row) => [$row->sales_day => (int) $row->amount]);

        $chart = [];
        for ($day = $from->copy()->startOfDay(); $day->lte($to); $day->addDay()) {
            $key = $day->toDateString();
            $chart[] = ['label' => \\App\\Support\\Storefront\\Display::jalali($day), 'amount' => $dailySales[$key] ?? 0];
        }

        $topProducts = OrderItem::query()
            ->whereHas('order', fn ($query) => $query
                ->where('payment_status', 'paid')
                ->whereBetween('created_at', [$from, $to]))
            ->selectRaw('product_name, SUM(quantity) as units, SUM(line_total) as revenue')
            ->groupBy('product_name')
            ->orderByDesc('units')
            ->limit(5)
            ->get();

        $maxDailySales = max(array_column($chart, 'amount') ?: [0]);

        return view('admin.dashboard', [
            'from' => $from,
            'to' => $to,
            'sales' => $sales,
            'paidCount' => $paidCount,
            'averageOrderValue' => $paidCount > 0 ? (int) round($sales / $paidCount) : 0,
            'pendingOrders' => Order::query()->whereIn('status', ['pending', 'processing'])->count(),
            'openCallbacks' => CallbackRequest::query()->open()->count(),
            'lowStockProducts' => Product::query()->where('is_active', true)->where('stock', '<=', 5)->count(),
            'chart' => $chart,
            'maxDailySales' => $maxDailySales,
            'topProducts' => $topProducts,
            'recentOrders' => Order::query()->latest('created_at')->limit(8)->get(),
        ]);
    }
}
