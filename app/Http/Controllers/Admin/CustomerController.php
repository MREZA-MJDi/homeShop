<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AuthorizesStoreAdmin;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    use AuthorizesStoreAdmin;

    public function index(Request $request): View
    {
        $this->authorizeStoreAdmin();

        $customers = User::query()
            ->withCount('orders')
            ->withSum('orders', 'total')
            ->when($request->filled('q'), function ($query) use ($request): void {
                $term = trim((string) $request->input('q'));
                $query->where(function ($nested) use ($term): void {
                    $nested->where('name', 'like', "%{$term}%")
                        ->orWhere('email', 'like', "%{$term}%")
                        ->orWhere('phone', 'like', "%{$term}%");
                });
            })
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('admin.customers.index', compact('customers'));
    }

    public function show(User $customer): View
    {
        $this->authorizeStoreAdmin();

        $customer->load([
            'orders' => fn ($query) => $query->latest()->limit(10),
            'addresses' => fn ($query) => $query->latest(),
        ]);

        return view('admin.customers.show', compact('customer'));
    }
}
