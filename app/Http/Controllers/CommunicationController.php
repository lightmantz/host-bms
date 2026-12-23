<?php

namespace App\Http\Controllers;

use App\Models\Communication;
use App\Models\Customer;
use App\Models\EmailTemplate;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class CommunicationController extends Controller
{
    public function index(Request $request)
    {
        $query = Communication::with('customer');

        if ($q = $request->string('q')->toString()) {
            $query->where(fn($qr) => $qr
                ->where('subject', 'like', "%{$q}%")
                ->orWhere('recipient_email', 'like', "%{$q}%")
                ->orWhereHas('customer', fn($c) => $c->where('name', 'like', "%{$q}%")));
        }
        if ($status = $request->string('status')->toString()) {
            $query->where('delivery_status', $status);
        }

        $messages = $query->orderByDesc('created_at')->paginate(20)->withQueryString();
        return view('communications.index', compact('messages'));
    }

    public function create()
    {
        return view('communications.create', [
            'customers' => Customer::where('status', 'active')->whereNotNull('email')->orderBy('name')->get(['id', 'name', 'email', 'reference']),
            'templates' => EmailTemplate::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id'     => ['nullable', 'exists:customers,id'],
            'recipient_email' => ['required', 'email'],
            'subject'         => ['required', 'string', 'max:255'],
            'body'            => ['required', 'string'],
            'attachment'      => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx,xlsx,xls', 'max:8192'],
        ]);

        $attachments = [];
        $file = $request->file('attachment');
        if ($file) {
            $path = $file->store('communications', 'public');
            $attachments[] = ['name' => $file->getClientOriginalName(), 'path' => $path];
        }

        $communication = Communication::create([
            'customer_id'     => $data['customer_id'] ?? null,
            'sender_email'    => Setting::get('business_email', config('mail.from.address')),
            'recipient_email' => $data['recipient_email'],
            'subject'         => $data['subject'],
            'body'            => $data['body'],
            'attachments'     => $attachments,
            'delivery_status' => 'pending',
        ]);

        $this->send($communication);

        return redirect()->route('communications.show', $communication)
            ->with('success', 'Message ' . ($communication->fresh()->delivery_status === 'sent' ? 'sent.' : 'queued/failed — see details.'));
    }

    public function show(Communication $communication)
    {
        $communication->load('customer');
        return view('communications.show', compact('communication'));
    }

    public function destroy(Communication $communication)
    {
        $communication->delete();
        return redirect()->route('communications.index')->with('success', 'Message deleted from history.');
    }

    public function resend(Communication $communication)
    {
        $communication->update(['delivery_status' => 'pending', 'error_message' => null]);
        $this->send($communication->fresh());
        return back()->with('success', 'Resend attempted.');
    }

    private function send(Communication $communication): void
    {
        try {
            Mail::html($communication->body, function ($msg) use ($communication) {
                $msg->to($communication->recipient_email)
                    ->subject($communication->subject);

                foreach ($communication->attachments ?? [] as $att) {
                    $disk = \Illuminate\Support\Facades\Storage::disk('public');
                    if ($disk->exists($att['path'])) {
                        $msg->attachData($disk->get($att['path']), $att['name']);
                    }
                }
            });

            $communication->update(['delivery_status' => 'sent']);
        } catch (\Throwable $e) {
            $communication->update([
                'delivery_status' => 'failed',
                'error_message'   => substr($e->getMessage(), 0, 500),
            ]);
        }
    }
}