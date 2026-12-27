<?php

namespace App\Services;

use App\Models\Communication;
use App\Models\Domain;
use App\Models\EmailTemplate;
use App\Models\Invoice;
use App\Models\ReminderLog;
use App\Models\Setting;
use App\Models\Subscription;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Mail;

class ReminderService
{
    /** Reminder windows in days → key used in Setting + log */
    public const WINDOWS = [30, 14, 7];

    public function run(): array
    {
        $result = ['subscriptions' => 0, 'domains' => 0, 'skipped' => 0, 'failed' => 0];

        // Refresh statuses first so expiring_soon / expired is current
        foreach (Subscription::whereNotIn('status', ['cancelled', 'suspended', 'pending'])->get() as $s) {
            $s->refreshStatus();
        }
        foreach (Domain::whereNotIn('status', ['cancelled', 'suspended', 'pending_registration', 'pending_renewal'])->get() as $d) {
            $d->refreshStatus();
        }

        // Subscriptions: expiring_soon (30/14/7) + expired (optional overdue)
        foreach (Subscription::with(['customer', 'package', 'domain'])
            ->whereIn('status', ['expiring_soon', 'expired'])->get() as $sub) {
            $this->processSubscription($sub, $result);
        }

        // Domains: same
        foreach (Domain::with('customer')
            ->whereIn('status', ['expiring_soon', 'expired'])->get() as $domain) {
            $this->processDomain($domain, $result);
        }

        return $result;
    }

    private function processSubscription(Subscription $sub, array &$result): void
    {
        $days = $sub->daysUntilExpiry();
        if ($days === null) return;

        [$window, $key] = $this->resolveReminderSlot($days);
        if ($window === null) return;

        if (! Setting::get("reminder_{$window}_enabled", '1') == '1') {
            $result['skipped']++;
            return;
        }

        $type = "sub_{$key}";

        if ($this->alreadySent($sub, $type)) {
            $result['skipped']++;
            return;
        }

        if (! $sub->customer?->email) {
            $result['skipped']++;
            return;
        }

        // Find or create renewal invoice
        $invoice = $this->findOrCreateInvoice($sub);

        $ok = $this->send($sub, $type, [
            'customer_name'  => $sub->customer->name,
            'service'        => "Hosting — {$sub->package?->name}",
            'expiry_date'    => $sub->expiry_date->format('d/m/Y'),
            'amount'         => number_format((float) $sub->agreed_price, 0),
            'invoice_number' => $invoice?->invoice_number ?? '—',
        ], $invoice);

        $ok ? $result['subscriptions']++ : $result['failed']++;
    }

    private function processDomain(Domain $domain, array &$result): void
    {
        $days = $domain->daysUntilExpiry();
        if ($days === null) return;

        [$window, $key] = $this->resolveReminderSlot($days);
        if ($window === null) return;

        if (! Setting::get("reminder_{$window}_enabled", '1') == '1') {
            $result['skipped']++;
            return;
        }

        $type = "domain_{$key}";

        if ($this->alreadySent($domain, $type)) {
            $result['skipped']++;
            return;
        }

        if (! $domain->customer?->email) {
            $result['skipped']++;
            return;
        }

        $ok = $this->send($domain, $type, [
            'customer_name'  => $domain->customer->name,
            'service'        => "Domain — {$domain->full_name}",
            'expiry_date'    => $domain->expiry_date->format('d/m/Y'),
            'amount'         => number_format((float) $domain->selling_price, 0),
            'invoice_number' => '—',
        ], null);

        $ok ? $result['domains']++ : $result['failed']++;
    }

    /**
     * Map days-until-expiry to a reminder slot.
     *
     * Returns [window, key]:
     *   [30, '30']       — 30-day reminder (23..30 days left)
     *   [14, '14']       — 14-day reminder (7..14 days left)
     *   [7,  '7']        — 7-day reminder  (1..6 days left)
     *   [0,  'expiry']   — expiry-day notice (0 days left)
     *   [-1, 'overdue']  — overdue notice   (negative days)
     *   [null, null]     — no slot matches
     */
    private function resolveReminderSlot(int $days): array
    {
        if ($days <= -1) {
            return [0, 'overdue'];     // uses grace_period / reminder_overdue_enabled
        }
        if ($days === 0) {
            return [0, 'expiry'];
        }

        foreach (self::WINDOWS as $w) {
            if ($days <= $w && $days > ($w - 7)) {
                return [$w, (string) $w];
            }
        }

        return [null, null];
    }

    private function alreadySent($model, string $type): bool
    {
        return ReminderLog::where('remindable_type', get_class($model))
            ->where('remindable_id', $model->id)
            ->where('reminder_type', $type)
            ->where('status', 'sent')
            ->exists();
    }

    private function findOrCreateInvoice(Subscription $sub): ?Invoice
    {
        $existing = Invoice::where('reference_type', Subscription::class)
            ->where('reference_id', $sub->id)
            ->whereIn('status', ['unpaid', 'partially_paid', 'overdue'])
            ->first();

        if ($existing) return $existing;

        try {
            return app(\App\Http\Controllers\SubscriptionController::class)
                ->renewalInvoiceFor($sub);
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function send($model, string $type, array $vars, ?Invoice $invoice): bool
    {
        // Choose the right template by reminder type.
        // Type formats: sub_30, domain_30, sub_14, sub_7, sub_expiry, domain_overdue, etc.
        $slug = match (true) {
            str_ends_with($type, '_30')     => 'expiry_reminder_30',
            str_ends_with($type, '_14')     => 'expiry_reminder_14',
            str_ends_with($type, '_7')      => 'expiry_reminder_7',
            str_ends_with($type, '_expiry') => 'expiry_reminder_expiry',
            str_ends_with($type, '_overdue')=> 'expiry_reminder_overdue',
            default                         => 'expiry_reminder',
        };

        $template = EmailTemplate::forSlug($slug) ?? EmailTemplate::forSlug('expiry_reminder');

        $subject = $template?->subject ?? 'Reminder: {{service}} expires on {{expiry_date}}';
        $body    = $template?->body    ?? '<p>Dear {{customer_name}}, your {{service}} expires on {{expiry_date}}.</p>';

        // Replace all placeholders, including business_name (referenced in the new templates)
        $businessName = Setting::get('business_name', config('app.name'));

        $allVars = array_merge($vars, [
            'business_name' => $businessName,
        ]);

        foreach ($allVars as $k => $v) {
            $subject = str_replace('{{' . $k . '}}', (string) $v, $subject);
            $body    = str_replace('{{' . $k . '}}', (string) $v, $body);
        }

        // Append standard footer
        $footer = "\n<p><strong>{$businessName}</strong><br>"
            . Setting::get('business_phone', '') . ' · '
            . Setting::get('business_email', '') . '</p>';
        $body .= $footer;

        $email = $model->customer->email;

        $log = ReminderLog::create([
            'remindable_type' => get_class($model),
            'remindable_id'   => $model->id,
            'reminder_type'   => $type,
            'recipient_email' => $email,
            'status'          => 'pending',
        ]);

        try {
            $pdfData = null;
            if ($invoice) {
                $invoice->load(['customer', 'items']);
                $pdfData = Pdf::loadView('pdf.invoice', compact('invoice'))->setPaper('a4')->output();
            }

            Mail::html($body, function ($msg) use ($email, $subject, $pdfData, $invoice) {
                $msg->to($email)->subject($subject);
                if ($pdfData && $invoice) {
                    $msg->attachData($pdfData, $invoice->invoice_number . '.pdf', ['mime' => 'application/pdf']);
                }
            });

            $log->update(['status' => 'sent', 'sent_at' => now()]);

            // Record communication for history
            Communication::create([
                'customer_id'     => $model->customer_id,
                'sender_email'    => Setting::get('business_email', config('mail.from.address')),
                'recipient_email' => $email,
                'subject'         => $subject,
                'body'            => $body,
                'delivery_status' => 'sent',
                'related_type'    => get_class($model),
                'related_id'      => $model->id,
            ]);

            return true;
        } catch (\Throwable $e) {
            $log->update([
                'status'   => 'failed',
                'response' => substr($e->getMessage(), 0, 500),
            ]);
            return false;
        }
    }
}