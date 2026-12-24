@extends('portal.layout')
@section('title', 'My Profile')

@section('content')
    <div class="mx-auto max-w-3xl">
        <div class="card">
            <div class="card-body space-y-3 text-sm">
                <div class="flex justify-between"><span class="text-slate-500">Reference</span>
                    <code class="rounded bg-slate-100 px-1.5 py-0.5 text-xs">{{ $c->reference }}</code></div>
                <div class="flex justify-between"><span class="text-slate-500">Name</span>
                    <span class="font-semibold">{{ $c->name }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Type</span>
                    <span class="capitalize">{{ $c->type }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Email</span>
                    <span>{{ $c->email }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Phone</span>
                    <span>{{ $c->phone_primary ?? '—' }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Alt. Phone</span>
                    <span>{{ $c->phone_alternative ?? '—' }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Address</span>
                    <span class="text-right">{{ $c->address ?? '—' }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">City / Region</span>
                    <span>{{ $c->city ?? '—' }} / {{ $c->region ?? '—' }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Country</span>
                    <span>{{ $c->country }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">TIN</span>
                    <span>{{ $c->tin ?? '—' }}</span></div>
                <div class="flex justify-between"><span class="text-slate-500">Last login</span>
                    <span>{{ $c->portal_last_login_at?->format('d/m/Y H:i') ?? '—' }}</span></div>

                <hr class="my-3">
                <p class="text-xs text-slate-500">
                    Need to update your details? Contact
                    <a href="mailto:{{ \App\Models\Setting::get('business_email', '') }}"
                       class="text-brand-600 hover:underline">
                        {{ \App\Models\Setting::get('business_email', 'support') }}
                    </a>
                </p>
            </div>
        </div>
    </div>
@endsection