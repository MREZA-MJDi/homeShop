@php
    $enamadEnabled = \App\Models\StoreSetting::value('enamad_enabled', '0') === '1';
    $enamadId = (string) \App\Models\StoreSetting::value('enamad_id', '');
    $enamadCode = (string) \App\Models\StoreSetting::value('enamad_code', '');
@endphp

@if($enamadEnabled && preg_match('/\A[0-9]{1,32}\z/', $enamadId) && preg_match('/\A[A-Za-z0-9_-]{1,160}\z/', $enamadCode))
    <div class="av-footer-trust">
        <span class="av-footer-trust__label">نماد اعتماد الکترونیکی</span>
        <a
            href="https://trustseal.enamad.ir/?id={{ rawurlencode($enamadId) }}&amp;Code={{ rawurlencode($enamadCode) }}"
            target="_blank"
            rel="noopener noreferrer"
            referrerpolicy="origin"
            aria-label="مشاهده اعتبار نماد اعتماد الکترونیکی رزهوم"
        >
            <img
                src="https://trustseal.enamad.ir/logo.aspx?id={{ rawurlencode($enamadId) }}&amp;Code={{ rawurlencode($enamadCode) }}"
                alt="نماد اعتماد الکترونیکی"
                loading="lazy"
                referrerpolicy="origin"
            >
        </a>
    </div>
@endif
