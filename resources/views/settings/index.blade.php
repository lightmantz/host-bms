@extends('layouts.app')
@section('title', 'Settings')
@section('subtitle', 'Business, financial, email & subscription settings')

@section('content')
<form method="POST" action="{{ route('settings.update') }}" class="space-y-6">
    @csrf

    {{-- ===== Business Profile ===== --}}
    <div class="card">
        <div class="card-header">Business Profile</div>
        <div class="card-body grid grid-cols-1 gap-4 md:grid-cols-2">
            @foreach([
                'business_name'    => 'Business Name',
                'business_address' => 'Address',
                'business_phone'   => 'Phone',
                'business_email'   => 'Email',
                'business_website' => 'Website',
                'business_tin'     => 'TIN',
                'business_vat'     => 'VAT Number (TIN/VAT reg.)',
            ] as $key => $label)
                <div>
                    <label class="form-label">{{ $label }}</label>
                    <input type="text" name="{{ $key }}" value="{{ \App\Models\Setting::get($key, '') }}" class="form-input">
                </div>
            @endforeach

            <div>
                <label class="form-label">Signatory Name</label>
                <input type="text" name="business_signatory_name"
                       value="{{ \App\Models\Setting::get('business_signatory_name', '') }}" class="form-input">
            </div>
            <div>
                <label class="form-label">Signatory Title</label>
                <input type="text" name="business_signatory_title"
                       value="{{ \App\Models\Setting::get('business_signatory_title', '') }}" class="form-input">
            </div>

            <div class="md:col-span-2">
                <label class="form-label">Terms &amp; Conditions (shown on invoices)</label>
                <textarea name="business_terms" rows="4"
                          class="form-input">{{ \App\Models\Setting::get('business_terms', '') }}</textarea>
                <p class="mt-1 text-xs text-slate-400">One line per clause. Shown at the bottom of every invoice PDF.</p>
            </div>
        </div>
    </div>

    {{-- ===== Financial ===== --}}
    <div class="card">
        <div class="card-header">Financial</div>
        <div class="card-body grid grid-cols-1 gap-4 md:grid-cols-2">
            @foreach([
                'currency'           => 'Currency',
                'invoice_prefix'     => 'Invoice Prefix',
                'receipt_prefix'     => 'Receipt Prefix',
                'tax_percentage'     => 'Tax % (legacy)',
                'payment_terms_days' => 'Payment Terms (days)',
            ] as $key => $label)
                <div>
                    <label class="form-label">{{ $label }}</label>
                    <input type="text" name="{{ $key }}"
                           value="{{ \App\Models\Setting::get($key, '') }}" class="form-input">
                </div>
            @endforeach

            <div>
                <label class="form-label">VAT %</label>
                <input type="number" step="0.01" name="business_vat_percentage"
                       value="{{ \App\Models\Setting::get('business_vat_percentage', 18) }}" class="form-input">
                <p class="mt-1 text-xs text-slate-400">Applied automatically on invoices when the invoice tax field is 0.</p>
            </div>

            <div class="md:col-span-2">
                <label class="form-label">Bank Details</label>
                <textarea name="bank_details" rows="2"
                          class="form-input">{{ \App\Models\Setting::get('bank_details', '') }}</textarea>
            </div>
            <div class="md:col-span-2">
                <label class="form-label">Mobile Money Instructions</label>
                <textarea name="mobile_money_instructions" rows="2"
                          class="form-input">{{ \App\Models\Setting::get('mobile_money_instructions', '') }}</textarea>
            </div>
        </div>
    </div>

    {{-- ===== Email ===== --}}
    <div class="card">
        <div class="card-header">Email (SMTP)</div>
        <div class="card-body grid grid-cols-1 gap-4 md:grid-cols-2">
            @foreach([
                'mail_host'         => 'SMTP Host',
                'mail_port'         => 'SMTP Port',
                'mail_username'     => 'Username',
                'mail_password'     => 'Password',
                'mail_encryption'   => 'Encryption (tls/ssl)',
                'mail_from_address' => 'From Address',
                'mail_from_name'    => 'From Name',
            ] as $key => $label)
                <div>
                    <label class="form-label">{{ $label }}</label>
                    <input type="{{ $key === 'mail_password' ? 'password' : 'text' }}"
                           name="{{ $key }}"
                           value="{{ $key === 'mail_password' ? '' : \App\Models\Setting::get($key, '') }}"
                           class="form-input">
                    @if($key === 'mail_password')
                        <p class="mt-1 text-xs text-slate-400">Leave blank to keep the existing password.</p>
                    @endif
                </div>
            @endforeach
            <p class="md:col-span-2 text-xs text-slate-400">
                To apply these settings, ensure your <code>.env</code> has <code>MAIL_MAILER=smtp</code> and run
                <code>php artisan config:cache</code>.
            </p>
        </div>
    </div>

    {{-- ===== Subscription & Reminders ===== --}}
    <div class="card">
        <div class="card-header">Subscription &amp; Reminders</div>
        <div class="card-body grid grid-cols-1 gap-4 md:grid-cols-2">
            @foreach([
                'reminder_30_enabled'      => '30-day reminder',
                'reminder_14_enabled'      => '14-day reminder',
                'reminder_7_enabled'       => '7-day reminder',
                'reminder_expiry_enabled'  => 'Expiry day notice',
                'reminder_overdue_enabled' => 'Overdue notice',
            ] as $key => $label)
                <div>
                    <label class="form-label">{{ $label }}</label>
                    <select name="{{ $key }}" class="form-select">
                        <option value="1" @selected(\App\Models\Setting::get($key, '1')=='1')>Enabled</option>
                        <option value="0" @selected(\App\Models\Setting::get($key, '1')=='0')>Disabled</option>
                    </select>
                </div>
            @endforeach

            <div>
                <label class="form-label">Grace Period (days)</label>
                <input type="number" name="grace_period_days"
                       value="{{ \App\Models\Setting::get('grace_period_days', 7) }}" class="form-input">
            </div>
        </div>
    </div>

    {{-- ===== General ===== --}}
    <div class="card">
        <div class="card-header">General</div>
        <div class="card-body grid grid-cols-1 gap-4 md:grid-cols-2">
            @foreach([
                'app_name'    => 'App Name',
                'timezone'    => 'Timezone',
                'date_format' => 'Date Format',
            ] as $key => $label)
                <div>
                    <label class="form-label">{{ $label }}</label>
                    <input type="text" name="{{ $key }}"
                           value="{{ \App\Models\Setting::get($key, '') }}" class="form-input">
                </div>
            @endforeach
        </div>
    </div>

    <div class="flex items-center gap-2">
        <button class="btn-primary"><i class="bi bi-check-lg"></i> Save All Settings</button>
        <span class="text-xs text-slate-400">Changes take effect immediately on next page load.</span>
    </div>
</form>
@endsection