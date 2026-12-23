@extends('layouts.app')
@section('title', 'Communications')
@section('subtitle', 'Email history & customer communication')

@section('actions')
    <a href="{{ route('communications.create') }}" class="btn-primary btn-sm">
        <i class="bi bi-pencil-square"></i> Compose Email
    </a>
@endsection

@section('content')
    <div class="card">
        <div class="card-body">
            <form method="GET" class="mb-4 grid grid-cols-1 gap-2 md:grid-cols-6">
                <input type="text" name="q" value="{{ request('q') }}" class="form-input md:col-span-3"
                       placeholder="Subject, recipient, customer…">
                <select name="status" class="form-select md:col-span-2">
                    <option value="">All Status</option>
                    <option value="sent"    @selected(request('status')==='sent')>Sent</option>
                    <option value="pending" @selected(request('status')==='pending')>Pending</option>
                    <option value="failed"  @selected(request('status')==='failed')>Failed</option>
                </select>
                <div class="flex gap-2">
                    <button class="btn-primary btn-sm"><i class="bi bi-search"></i> Filter</button>
                    <a href="{{ route('communications.index') }}" class="btn-secondary btn-sm">Reset</a>
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="table-base w-full">
                    <thead class="bg-slate-50">
                        <tr>
                            <th>Subject</th><th>To</th><th>Customer</th>
                            <th>Date</th><th>Status</th><th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($messages as $m)
                        <tr>
                            <td>
                                <a href="{{ route('communications.show', $m) }}" class="font-medium text-brand-600 hover:underline">
                                    {{ $m->subject }}
                                </a>
                            </td>
                            <td class="text-slate-600">{{ $m->recipient_email }}</td>
                            <td class="text-slate-600">{{ $m->customer?->name ?? '—' }}</td>
                            <td>{{ $m->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <span class="{{ match($m->delivery_status) {
                                    'sent' => 'badge-success', 'failed' => 'badge-danger', default => 'badge-warn',
                                } }}">{{ ucfirst($m->delivery_status) }}</span>
                            </td>
                            <td class="text-right whitespace-nowrap">
                                <a href="{{ route('communications.show', $m) }}" class="btn-secondary btn-sm"><i class="bi bi-eye"></i></a>
                                @if($m->delivery_status !== 'sent')
                                    <form action="{{ route('communications.resend', $m) }}" method="POST" class="inline">
                                        @csrf <button class="btn-primary btn-sm"><i class="bi bi-arrow-repeat"></i></button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-10 text-center text-slate-400">No messages yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $messages->links() }}</div>
        </div>
    </div>
@endsection