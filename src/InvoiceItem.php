<?php

declare(strict_types=1);

namespace Fuxi\Invoice;

final readonly class InvoiceItem
{
    public function __construct(
        public string $description,
        public int $quantity,
        public int $unitPriceCents,
    ) {
        if (trim($description) === '') {
            throw new \InvalidArgumentException('Item description cannot be empty.');
        }
        if ($quantity <= 0) {
            throw new \InvalidArgumentException('Quantity must be greater than zero.');
        }
        if ($unitPriceCents < 0) {
            throw new \InvalidArgumentException('Unit price cannot be negative.');
        }
    }

    public function lineTotalCents(): int
    {
        return $this->quantity * $this->unitPriceCents;
    }
}
