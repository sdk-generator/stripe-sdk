<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post\LineItemsItem\PriceData\ProductData;

/**
 * tax_details
 */
final class TaxDetailsDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'performance_location' => [
            'maxLength' => 5000,
        ],
    ];

    public string $performance_location {
        set {
            $this->assigning('performance_location', $value);
            $this->performance_location = $value;
        }
    }
    public string|\SDKGenerator\Runtime\Clear $tax_code;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'performance_location' => is_string($value) ? $this->performance_location = $value : parent::assignMember($name, $value),
            'tax_code' => $value === '' ? $this->tax_code = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->tax_code = $value : parent::assignMember($name, $value)),
            default => parent::assignMember($name, $value),
        };
    }
}
