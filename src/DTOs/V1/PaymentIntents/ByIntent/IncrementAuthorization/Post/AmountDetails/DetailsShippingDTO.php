<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\IncrementAuthorization\Post\AmountDetails;

/**
 * amount_details_shipping_param
 */
final class DetailsShippingDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'from_postal_code' => [
            'maxLength' => 10,
        ],
        'to_postal_code' => [
            'maxLength' => 10,
        ],
    ];

    public int|\SDKGenerator\Runtime\Clear $amount;
    public string|\SDKGenerator\Runtime\Clear $from_postal_code {
        set {
            $this->assigning('from_postal_code', $value);
            $this->from_postal_code = $value;
        }
    }
    public string|\SDKGenerator\Runtime\Clear $to_postal_code {
        set {
            $this->assigning('to_postal_code', $value);
            $this->to_postal_code = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'amount' => $value === '' ? $this->amount = \SDKGenerator\Runtime\Clear::Value : (is_int($value) ? $this->amount = $value : parent::assignMember($name, $value)),
            'from_postal_code' => $value === '' ? $this->from_postal_code = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->from_postal_code = $value : parent::assignMember($name, $value)),
            'to_postal_code' => $value === '' ? $this->to_postal_code = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->to_postal_code = $value : parent::assignMember($name, $value)),
            default => parent::assignMember($name, $value),
        };
    }
}
