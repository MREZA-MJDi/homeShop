<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function show(): View
    {
        return view('storefront.pages.contact');
    }


    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'contact' => ['required', 'string', 'max:190'],
            'subject' => ['required', 'string', 'max:190'],
            'message' => ['required', 'string', 'min:10', 'max:6000'],
        ]);
        $data['user_id'] = $request->user()?->id;
        ContactMessage::query()->create($data);
        return back()->with('success', 'پیامت ثبت شد. کارشناسان فروشگاه آن را بررسی می‌کنند.');
    }
}
