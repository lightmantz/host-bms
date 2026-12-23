@extends('layouts.app')
@section('title', $communication->subject)
@section('subtitle', "To: {$communication->recipient_email}")

@section('actions')
    @if($communication->delivery_status !== 'sent')
        <form action="{{ route('communications.resend', $communication) }}" method="POST" class="inline">
            @csrf <button class="btn-primary btn-sm"><i class="bi bi-arrow-repeat"></i> Resend</button>
        </form>
    @endif
    <form action="{{ route('communications.destroy', $communication) }}" method="POST" onsubmit="return confirm('Delete?')">
        @csrf @method('DELETE')
        <button class="btn-danger btn-sm"><i class="bi bi-trash"></i></button>
    </form>
@endsection

@section('content')
<div class="mx-auto max-w-3xl space-y-4">
    <div class="card">
        <div class="card-body space-y-3 text-sm">
            <div class="flex justify-between"><span class="text-slate-500">From</span><span>{{ $communication->sender_email }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">To</span><span>{{ $communication->recipient_email }}</span></div>
            @if($communication->customer)
                <div class="flex justify-between"><span class="text-slate-500">Customer</span>
                    <a href="{{ route('customers.show', $communication->customer) }}" class="text-brand-600">{{ $communication->customer->name }}</a></div>
            @endif
            <div class="flex justify-between"><span class="text-slate-500">Sent</span><span>{{ $communication->created_at->format('d/m/Y H:i') }}</span></div>
            <div class="flex justify-between"><span class="text-slate-500">Status</span>
                <span class="{{ match($communication->delivery_status) {
                    'sent' => 'badge-success', 'failed' => 'badge-danger', default => 'badge-warn',
                } }}">{{ ucfirst($communication->delivery_status) }}</span>
            </div>
            @if($communication->error_message)
                <div class="rounded border border-red-200 bg-red-50 p-2 text-xs text-red-700">{{ $communication->error_message }}</div>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-header">{{ $communication->subject }}</div>
        <div class="card-body prose max-w-none text-sm">{!! $communication->body !!}</div>
    </div>

    @if(!empty($communication->attachments))
        <div class="card">
            <div class="card-header">Attachments</div>
            <div class="card-body">
                @foreach($communication->attachments as $a)
                    <a href="{{ Storage::url($a['path']) }}" target="_blank"
                       class="inline-flex items-center gap-2 rounded border border-slate-200 px-3 py-1.5 text-sm text-brand-600 hover:bg-slate-50">
                        <i class="bi bi-paperclip"></i> {{ $a['name'] }}
                    </a>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection