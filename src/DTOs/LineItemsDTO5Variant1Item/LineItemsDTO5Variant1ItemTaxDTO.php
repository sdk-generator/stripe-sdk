<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\LineItemsDTO5Variant1Item;

/**
 * amount_details_line_item_tax_param
 */
final class LineItemsDTO5Variant1ItemTaxDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'total_tax_amount',
    ];

    public int $total_tax_amount;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'total_tax_amount' => is_int($value) ? $this->total_tax_amount = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
