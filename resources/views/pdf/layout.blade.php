<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>@yield('title')</title>
    <style>
        * { box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1e293b; margin: 0; padding: 30px 40px; }
        table { width: 100%; border-collapse: collapse; }
        .header { display: flex; justify-content: space-between; margin-bottom: 24px; }
        .brand { font-size: 18px; font-weight: bold; color: #2563eb; }
        .muted { color: #64748b; }
        .h-title { font-size: 22px; font-weight: bold; text-align: right; }
        .info-block { margin-bottom: 12px; }
        .info-block strong { display: inline-block; width: 100px; }
        .items th { background: #f1f5f9; padding: 8px 6px; text-align: left; font-size: 11px; text-transform: uppercase; color: #64748b; border-bottom: 1px solid #e2e8f0; }
        .items td { padding: 8px 6px; border-bottom: 1px solid #e2e8f0; }
        .items .num { text-align: right; }
        .totals td { padding: 6px 6px; }
        .totals .label { text-align: right; color: #64748b; }
        .totals .value { text-align: right; font-weight: 600; }
        .totals .grand { font-size: 15px; color: #0f172a; border-top: 2px solid #cbd5e1; padding-top: 8px; }
        .badge { display: inline-block; padding: 3px 8px; border-radius: 4px; font-size: 10px; font-weight: bold; text-transform: uppercase; }
        .badge-paid { background: #dcfce7; color: #166534; }
        .badge-unpaid { background: #fef3c7; color: #92400e; }
        .badge-overdue { background: #fee2e2; color: #991b1b; }
        .badge-draft { background: #e2e8f0; color: #475569; }
        .badge-partial { background: #dbeafe; color: #1e40af; }
        .badge-cancelled { background: #f1f5f9; color: #64748b; }
        .footer { position: fixed; bottom: 20px; left: 40px; right: 40px; font-size: 10px; color: #94a3b8; border-top: 1px solid #e2e8f0; padding-top: 8px; }
    </style>
</head>
<body>
    @yield('content')
    <div class="footer">
        {{ \App\Models\Setting::get('business_name', config('app.name')) }}
        @php $phone = \App\Models\Setting::get('business_phone'); @endphp
        @if($phone) · {{ $phone }} @endif
        @php $email = \App\Models\Setting::get('business_email'); @endphp
        @if($email) · {{ $email }} @endif
        · Generated {{ now()->format('d/m/Y H:i') }}
    </div>
</body>
</html>