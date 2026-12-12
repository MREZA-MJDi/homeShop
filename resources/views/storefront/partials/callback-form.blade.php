<form method="post" action="{{ route('storefront.callback.store') }}" class="grid gap-3">
    @csrf
    <label class="grid gap-1 text-sm">نام شما<input name="name" required maxlength="160" autocomplete="name" class="rounded-lg border-slate-300"></label>
    <label class="grid gap-1 text-sm">شماره تماس<input name="phone" required maxlength="32" inputmode="tel" autocomplete="tel" class="rounded-lg border-slate-300"></label>
    <label class="grid gap-1 text-sm">توضیح (اختیاری)<textarea name="note" maxlength="1000" rows="2" class="rounded-lg border-slate-300"></textarea></label>
    <button class="rounded-lg bg-slate-900 px-5 py-3 font-bold text-white">درخواست تماس با من</button>
</form>
