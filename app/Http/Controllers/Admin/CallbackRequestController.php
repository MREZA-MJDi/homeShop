<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AuthorizesStoreAdmin;
use App\Http\Controllers\Controller;
use App\Models\CallbackRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CallbackRequestController extends Controller
{
    use AuthorizesStoreAdmin;

    public function index(): View
    {
        $this->authorizeStoreAdmin();

        return view('admin.callbacks.index', [
            'requests' => CallbackRequest::query()->latest()->paginate(20),
        ]);
    }

    public function update(Request $request, CallbackRequest $callbackRequest): RedirectResponse
    {
        $this->authorizeStoreAdmin();

        $data = $request->validate([
            'status' => ['required', 'in:new,in_progress,contacted,closed'],
        ]);

        $callbackRequest->update([
            'status' => $data['status'],
            'contacted_at' => $data['status'] === 'contacted'
                ? ($callbackRequest->contacted_at ?? now())
                : $callbackRequest->contacted_at,
        ]);

        return back()->with('success', 'وضعیت درخواست تماس به‌روزرسانی شد.');
    }
}
