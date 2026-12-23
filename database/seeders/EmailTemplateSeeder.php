<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\EmailTemplate;

class EmailTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $templates = [
            [
                'name' => 'Welcome Message',
                'slug' => 'welcome',
                'subject' => 'Welcome to {{business_name}}',
                'body' => "<p>Dear {{customer_name}},</p><p>Welcome to {{business_name}}! We're delighted to have you.</p><p>Regards,<br>{{business_name}}</p>",
            ],
            [
                'name' => 'Invoice',
                'slug' => 'invoice',
                'subject' => 'Invoice {{invoice_number}} from {{business_name}}',
                'body' => "<p>Dear {{customer_name}},</p><p>Please find attached invoice <strong>{{invoice_number}}</strong> for TZS {{amount}} due on {{due_date}}.</p><p>Regards,<br>{{business_name}}</p>",
            ],
            [
                'name' => 'Payment Confirmation',
                'slug' => 'payment_confirmation',
                'subject' => 'Payment Received - {{receipt_number}}',
                'body' => "<p>Dear {{customer_name}},</p><p>We have received your payment of TZS {{amount}}. Receipt: {{receipt_number}}.</p><p>Thank you,<br>{{business_name}}</p>",
            ],
            [
                'name' => 'Expiry Reminder',
                'slug' => 'expiry_reminder',
                'subject' => 'Reminder: {{service}} expires on {{expiry_date}}',
                'body' => "<p>Dear {{customer_name}},</p><p>This is a friendly reminder that your <strong>{{service}}</strong> is due to expire on <strong>{{expiry_date}}</strong>.</p><p>Please renew to avoid disruption.</p><p>Regards,<br>{{business_name}}</p>",
            ],
            [
                'name' => 'Service Completion',
                'slug' => 'service_completed',
                'subject' => 'Your service is complete',
                'body' => "<p>Dear {{customer_name}},</p><p>Your service <strong>{{service}}</strong> has been completed.</p><p>Regards,<br>{{business_name}}</p>",
            ],
        ];

        foreach ($templates as $tpl) {
            EmailTemplate::firstOrCreate(['slug' => $tpl['slug']], $tpl);
        }
    }
}