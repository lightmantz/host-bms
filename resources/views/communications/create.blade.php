@extends('layouts.app')
@section('title', 'Compose Email')
@section('subtitle', 'Send a message to a customer contact')

@section('content')
    <div class="mx-auto max-w-4xl">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('communications.store') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <label class="form-label">Customer (optional)</label>
                            <select name="customer_id" id="customer_select" class="form-select">
                                <option value="">— None —</option>
                                @foreach($customers as $c)
                                    <option value="{{ $c->id }}" data-email="{{ $c->email }}">
                                        {{ $c->name }} ({{ $c->reference }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="form-label">To Email <span class="text-red-500">*</span></label>
                            <input type="email" name="recipient_email" id="recipient_email" class="form-input" required>
                        </div>
                    </div>

                    <div>
                        <label class="form-label">Template (optional)</label>
                        <select name="template" id="template_select" class="form-select">
                            <option value="">— None (type manually) —</option>
                            @foreach($templates as $t)
                                <option value="{{ $t->id }}" data-subject="{{ $t->subject }}" data-body="{{ $t->body }}">
                                    {{ $t->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="form-label">Subject <span class="text-red-500">*</span></label>
                        <input type="text" name="subject" id="subject" class="form-input" required>
                    </div>

                    <div>
                        <label class="form-label">Message <span class="text-red-500">*</span></label>
                        <textarea name="body" id="body" rows="8" class="form-input font-mono text-sm" required></textarea>
                    </div>

                    <div>
                        <label class="form-label">Attachment (optional, max 8MB)</label>
                        <input type="file" name="attachment" class="form-input" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xlsx,.xls">
                    </div>

                    <div class="flex gap-2">
                        <button class="btn-primary"><i class="bi bi-send"></i> Send Email</button>
                        <a href="{{ route('communications.index') }}" class="btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.getElementById('customer_select').addEventListener('change', function () {
        const email = this.options[this.selectedIndex].dataset.email;
        if (email) document.getElementById('recipient_email').value = email;
    });

    document.getElementById('template_select').addEventListener('change', function () {
        const opt = this.options[this.selectedIndex];
        if (opt.dataset.subject) document.getElementById('subject').value = opt.dataset.subject;
        if (opt.dataset.body) document.getElementById('body').value = opt.dataset.body;
    });
</script>
@endpush