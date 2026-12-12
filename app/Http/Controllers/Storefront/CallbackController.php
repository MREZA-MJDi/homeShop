<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\CallbackRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CallbackController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'phone' => ['required', 'string', 'max:32', 'regex:/^[0-9۰-۹+()\-\s]{7,32}$/u'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        CallbackRequest::query()->create($data);

        return back()->with('success', 'درخواست تماس شما ثبت شد؛ در اولین فرصت با شما تماس می‌گیریم.');
    }
}
