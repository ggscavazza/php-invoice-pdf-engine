<?php

declare(strict_types=1);

namespace Fuxi\Invoice;

final class InvoiceCalculator
{
    /**
     * @return array{subtotal_cents: int, discount_cents: int, taxable_cents: int, tax_cents: int, total_cents: int}
     */
    public function calculate(Invoice $invoice): array
    {
        $subtotal = 0;
        foreach ($invoice->items as $item) {
            $subtotal += $item->lineTotalCents();
        }
        $discount = min($subtotal, $invoice->discountCents);
        $taxable = $subtotal - $discount;
        $tax = (int) round(($taxable * $invoice->taxRateBasisPoints) / 10000);

        return [
            'subtotal_cents' => $subtotal,
            'discount_cents' => $discount,
            'taxable_cents' => $taxable,
            'tax_cents' => $tax,
            'total_cents' => $taxable + $tax,
        ];
    }
}
