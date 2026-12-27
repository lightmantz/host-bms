<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\EmailTemplate;

class EmailTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            // ── Fallback (used if a windowed template is missing) ────────────────
            [
                'name'    => 'Expiry Reminder',
                'slug'    => 'expiry_reminder',
                'subject' => 'Reminder: {{service}} expires on {{expiry_date}}',
                'body'    => "<p>Dear {{customer_name}},</p>"
                           . "<p>This is a friendly reminder that your <strong>{{service}}</strong> is due to expire on <strong>{{expiry_date}}</strong>.</p>"
                           . "<p>Amount due: <strong>TZS {{amount}}</strong><br>"
                           . "Invoice: <strong>{{invoice_number}}</strong></p>"
                           . "<p>Please renew to avoid any disruption. The invoice PDF is attached for your convenience.</p>"
                           . "<p>Regards,<br><strong>{{business_name}}</strong></p>",
            ],

            // ── 30-day notice ────────────────────────────────────────────────────
            [
                'name'    => 'Expiry Reminder — 30 days',
                'slug'    => 'expiry_reminder_30',
                'subject' => 'Friendly reminder: {{service}} expires in 30 days ({{expiry_date}})',
                'body'    => "<p>Dear {{customer_name}},</p>"
                           . "<p>This is a friendly reminder that your <strong>{{service}}</strong> will expire on <strong>{{expiry_date}}</strong> — that's about 30 days from now.</p>"
                           . "<p>Amount due: <strong>TZS {{amount}}</strong><br>"
                           . "Invoice: <strong>{{invoice_number}}</strong></p>"
                           . "<p>Please renew to avoid any disruption. The invoice PDF is attached for your convenience.</p>"
                           . "<p>Regards,<br><strong>{{business_name}}</strong></p>",
            ],

            // ── 14-day notice ────────────────────────────────────────────────────
            [
                'name'    => 'Expiry Reminder — 14 days',
                'slug'    => 'expiry_reminder_14',
                'subject' => 'Reminder: {{service}} expires in 14 days ({{expiry_date}})',
                'body'    => "<p>Dear {{customer_name}},</p>"
                           . "<p>Your <strong>{{service}}</strong> expires on <strong>{{expiry_date}}</strong> — about two weeks from now.</p>"
                           . "<p>Amount due: <strong>TZS {{amount}}</strong><br>"
                           . "Invoice: <strong>{{invoice_number}}</strong></p>"
                           . "<p>Please renew soon to keep your service running smoothly.</p>"
                           . "<p>Regards,<br><strong>{{business_name}}</strong></p>",
            ],

            // ── 7-day notice ─────────────────────────────────────────────────────
            [
                'name'    => 'Expiry Reminder — 7 days',
                'slug'    => 'expiry_reminder_7',
                'subject' => 'Urgent: {{service}} expires in 7 days ({{expiry_date}})',
                'body'    => "<p>Dear {{customer_name}},</p>"
                           . "<p>Just a heads-up — your <strong>{{service}}</strong> will expire on <strong>{{expiry_date}}</strong>, which is <strong>7 days away</strong>.</p>"
                           . "<p>Amount due: <strong>TZS {{amount}}</strong><br>"
                           . "Invoice: <strong>{{invoice_number}}</strong></p>"
                           . "<p>Please renew before the expiry date to avoid suspension.</p>"
                           . "<p>Regards,<br><strong>{{business_name}}</strong></p>",
            ],

            // ── Expiry-day notice ────────────────────────────────────────────────
            [
                'name'    => 'Expiry Reminder — Expiry Day',
                'slug'    => 'expiry_reminder_expiry',
                'subject' => 'Your {{service}} expires today ({{expiry_date}})',
                'body'    => "<p>Dear {{customer_name}},</p>"
                           . "<p>Your <strong>{{service}}</strong> is due to expire <strong>today</strong> ({{expiry_date}}).</p>"
                           . "<p>Amount due: <strong>TZS {{amount}}</strong><br>"
                           . "Invoice: <strong>{{invoice_number}}</strong></p>"
                           . "<p>Please renew immediately to avoid service interruption.</p>"
                           . "<p>Regards,<br><strong>{{business_name}}</strong></p>",
            ],

            // ── Overdue notice (optional, driven by reminder_overdue_enabled) ────
            [
                'name'    => 'Expiry Reminder — Overdue',
                'slug'    => 'expiry_reminder_overdue',
                'subject' => 'Overdue: your {{service}} expired on {{expiry_date}}',
                'body'    => "<p>Dear {{customer_name}},</p>"
                           . "<p>Your <strong>{{service}}</strong> expired on <strong>{{expiry_date}}</strong> and is now overdue.</p>"
                           . "<p>Amount due: <strong>TZS {{amount}}</strong><br>"
                           . "Invoice: <strong>{{invoice_number}}</strong></p>"
                           . "<p>Please renew immediately to restore service. If the service is already suspended, reactivation occurs once payment is confirmed.</p>"
                           . "<p>Regards,<br><strong>{{business_name}}</strong></p>",
            ],

            // ── Other seeded templates (kept as before) ──────────────────────────
            [
                'name'    => 'Welcome Message',
                'slug'    => 'welcome',
                'subject' => 'Welcome to {{business_name}}',
                'body'    => "<p>Dear {{customer_name}},</p>"
                           . "<p>Welcome to {{business_name}}! We're delighted to have you.</p>"
                           . "<p>Regards,<br>{{business_name}}</p>",
            ],
            [
                'name'    => 'Invoice',
                'slug'    => 'invoice',
                'subject' => 'Invoice {{invoice_number}} from {{business_name}}',
                'body'    => "<p>Dear {{customer_name}},</p>"
                           . "<p>Please find attached invoice <strong>{{invoice_number}}</strong> for TZS {{amount}} due on {{due_date}}.</p>"
                           . "<p>Regards,<br>{{business_name}}</p>",
            ],
            [
                'name'    => 'Payment Confirmation',
                'slug'    => 'payment_confirmation',
                'subject' => 'Payment Received - {{receipt_number}}',
                'body'    => "<p>Dear {{customer_name}},</p>"
                           . "<p>We have received your payment of TZS {{amount}}. Receipt: {{receipt_number}}.</p>"
                           . "<p>Thank you,<br>{{business_name}}</p>",
            ],
            [
                'name'    => 'Service Completion',
                'slug'    => 'service_completed',
                'subject' => 'Your service is complete',
                'body'    => "<p>Dear {{customer_name}},</p>"
                           . "<p>Your service <strong>{{service}}</strong> has been completed.</p>"
                           . "<p>Regards,<br>{{business_name}}</p>",
            ],
        ];

        foreach ($templates as $tpl) {
            // updateOrCreate so that existing templates get refreshed on re-seed
            EmailTemplate::updateOrCreate(['slug' => $tpl['slug']], $tpl);
        }
    }
}