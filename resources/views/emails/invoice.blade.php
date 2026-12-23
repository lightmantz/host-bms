<!DOCTYPE html>
<html>
<head><meta charset="utf-8"></head>
<body style="font-family:Arial,sans-serif;color:#334155;background:#f8fafc;margin:0;padding:30px;">
    <div style="max-width:600px;margin:auto;background:#fff;border-radius:8px;padding:30px;">
        <h2 style="margin:0 0 8px;color:#0f172a;">Invoice {{ $invoice->invoice_number }}</h2>
        <p>Dear {{ $invoice->customer->name }},</p>
        <p>Please find attached invoice <strong>{{ $invoice->invoice_number }}</strong> dated
            {{ $invoice->invoice_date->format('d/m/Y') }}, due on <strong>{{ $invoice->due_date->format('d/m/Y') }}</strong>.</p>

        <table style="width:100%;border-collapse:collapse;margin:20px 0;">
            <tr style="background:#f1f5f9;">
                <th style="text-align:left;padding:8px;">Description</th>
                <th style="text-align:right;padding:8px;">Amount</th>
            </tr>
            @foreach($invoice->items as $item)
                <tr>
                    <td style="padding:8px;border-bottom:1px solid #e2e8f0;">{{ $item->description }}</td>
                    <td style="padding:8px;border-bottom:1px solid #e2e8f0;text-align:right;">TZS {{ number_format($item->total, 0) }}</td>
                </tr>
            @endforeach
            <tr>
                <td style="padding:8px;text-align:right;font-weight:bold;">Total:</td>
                <td style="padding:8px;text-align:right;font-weight:bold;">TZS {{ number_format($invoice->total, 0) }}</td>
            </tr>
        </table>

        <p>The PDF invoice is attached. Please contact us if you have any questions.</p>
        <p>Regards,<br><strong>{{ \App\Models\Setting::get('business_name', config('app.name')) }}</strong></p>
    </div>
</body>
</html>