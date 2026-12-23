<?php

declare(strict_types=1);

namespace Fuxi\Invoice\Tests;

use Fuxi\Invoice\Invoice;
use Fuxi\Invoice\InvoiceCalculator;
use Fuxi\Invoice\InvoiceItem;
use PHPUnit\Framework\TestCase;

final class InvoiceCalculatorTest extends TestCase
{
    public function testCalculatesTotalsWithDiscountAndTaxInCents(): void
    {
        $invoice = new Invoice(
            number: 'INV-2026-001',
            customerName: 'Fuxi Client',
            currency: 'EUR',
            items: [
                new InvoiceItem('Backend consulting', 2, 10000),
                new InvoiceItem('Hosting setup', 1, 5000),
            ],
            taxRateBasisPoints: 2300,
            discountCents: 5000,
        );

        $totals = (new InvoiceCalculator())->calculate($invoice);

        self::assertSame(25000, $totals['subtotal_cents']);
        self::assertSame(5000, $totals['discount_cents']);
        self::assertSame(20000, $totals['taxable_cents']);
        self::assertSame(4600, $totals['tax_cents']);
        self::assertSame(24600, $totals['total_cents']);
    }
}
