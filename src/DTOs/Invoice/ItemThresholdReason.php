<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Invoice;

/**
 * InvoiceItemThresholdReason
 */
final class ItemThresholdReason extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'line_item_ids',
        'usage_gte',
    ];

    /**
     * The IDs of the line items that triggered the threshold invoice.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $line_item_ids;
    /**
     * The quantity threshold boundary that applied to the given line item.
     */
    public int $usage_gte;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'line_item_ids' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->line_item_ids = $list : parent::assignMember($name, $value),
            'usage_gte' => is_int($value) ? $this->usage_gte = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
