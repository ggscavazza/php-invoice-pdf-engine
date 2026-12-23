<?php

declare(strict_types=1);

namespace Fuxi\Invoice;

final class InvoiceHtmlRenderer
{
    public function __construct(
        private readonly InvoiceCalculator $calculator = new InvoiceCalculator(),
    ) {
    }

    public function render(Invoice $invoice): string
    {
        $totals = $this->calculator->calculate($invoice);
        $esc = static fn (string $v): string => htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        $fmt = static fn (int $cents): string => number_format($cents / 100, 2, '.', ',');

        $rows = '';
        foreach ($invoice->items as $item) {
            $rows .= sprintf(
                '<tr><td>%s</td><td>%d</td><td>%s %s</td><td>%s %s</td></tr>',
                $esc($item->description),
                $item->quantity,
                $esc($invoice->currency),
                $fmt($item->unitPriceCents),
                $esc($invoice->currency),
                $fmt($item->lineTotalCents()),
            );
        }

        $qrPayload = sprintf('PAY|%s|%s|%d', $invoice->number, $invoice->currency, $totals['total_cents']);

        return <<<HTML
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Invoice {$esc($invoice->number)}</title>
  <style>body{font-family:system-ui,sans-serif;max-width:760px;margin:2rem auto;color:#111}table{width:100%;border-collapse:collapse}th,td{border-bottom:1px solid #ddd;padding:.5rem;text-align:left}</style>
</head>
<body>
  <h1>Invoice {$esc($invoice->number)}</h1>
  <p><strong>Customer:</strong> {$esc($invoice->customerName)}</p>
  <table>
    <thead><tr><th>Description</th><th>Qty</th><th>Unit</th><th>Total</th></tr></thead>
    <tbody>{$rows}</tbody>
  </table>
  <p><strong>Subtotal:</strong> {$esc($invoice->currency)} {$fmt($totals['subtotal_cents'])}</p>
  <p><strong>Discount:</strong> {$esc($invoice->currency)} {$fmt($totals['discount_cents'])}</p>
  <p><strong>Tax:</strong> {$esc($invoice->currency)} {$fmt($totals['tax_cents'])}</p>
  <h2>Total: {$esc($invoice->currency)} {$fmt($totals['total_cents'])}</h2>
  <p><code>QR: {$esc($qrPayload)}</code></p>
</body>
</html>
HTML;
    }
}
