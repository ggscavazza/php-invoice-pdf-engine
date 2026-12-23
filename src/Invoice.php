<?php

declare(strict_types=1);

namespace Fuxi\Invoice;

final readonly class Invoice
{
    /**
     * @param list<InvoiceItem> $items
     */
    public function __construct(
        public string $number,
        public string $customerName,
        public string $currency,
        public array $items,
        public int $taxRateBasisPoints = 2300,
        public int $discountCents = 0,
    ) {
        if (trim($number) === '' || trim($customerName) === '') {
            throw new \InvalidArgumentException('Invoice number and customer name are required.');
        }
        if ($items === []) {
            throw new \InvalidArgumentException('Invoice must contain at least one item.');
        }
        if ($taxRateBasisPoints < 0 || $taxRateBasisPoints > 10000) {
            throw new \InvalidArgumentException('Tax rate basis points must be between 0 and 10000.');
        }
        if ($discountCents < 0) {
            throw new \InvalidArgumentException('Discount cannot be negative.');
        }
    }
}
