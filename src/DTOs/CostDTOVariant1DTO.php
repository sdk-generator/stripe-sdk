<?php

declare(strict_types=1);

namespace StripeSDK\DTOs;

/**
 * shipping_cost
 */
final class CostDTOVariant1DTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'shipping_rate' => [
            'maxLength' => 5000,
        ],
    ];

    public string $shipping_rate {
        set {
            $this->assigning('shipping_rate', $value);
            $this->shipping_rate = $value;
        }
    }
    public \StripeSDK\DTOs\ShippingCostDTOVariant1\RateDataDTO $shipping_rate_data;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'shipping_rate' => is_string($value) ? $this->shipping_rate = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
