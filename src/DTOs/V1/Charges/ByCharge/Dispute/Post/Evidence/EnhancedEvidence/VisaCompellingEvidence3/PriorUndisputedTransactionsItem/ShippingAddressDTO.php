<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Charges\ByCharge\Dispute\Post\Evidence\EnhancedEvidence\VisaCompellingEvidence3\PriorUndisputedTransactionsItem;

/**
 * shipping_address
 */
final class ShippingAddressDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'city' => [
            'maxLength' => 5000,
        ],
        'country' => [
            'maxLength' => 5000,
        ],
        'line1' => [
            'maxLength' => 5000,
        ],
        'line2' => [
            'maxLength' => 5000,
        ],
        'postal_code' => [
            'maxLength' => 5000,
        ],
        'state' => [
            'maxLength' => 5000,
        ],
    ];

    public string|\SDKGenerator\Runtime\Clear $city {
        set {
            $this->assigning('city', $value);
            $this->city = $value;
        }
    }
    public string|\SDKGenerator\Runtime\Clear $country {
        set {
            $this->assigning('country', $value);
            $this->country = $value;
        }
    }
    public string|\SDKGenerator\Runtime\Clear $line1 {
        set {
            $this->assigning('line1', $value);
            $this->line1 = $value;
        }
    }
    public string|\SDKGenerator\Runtime\Clear $line2 {
        set {
            $this->assigning('line2', $value);
            $this->line2 = $value;
        }
    }
    public string|\SDKGenerator\Runtime\Clear $postal_code {
        set {
            $this->assigning('postal_code', $value);
            $this->postal_code = $value;
        }
    }
    public string|\SDKGenerator\Runtime\Clear $state {
        set {
            $this->assigning('state', $value);
            $this->state = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'city' => $value === '' ? $this->city = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->city = $value : parent::assignMember($name, $value)),
            'country' => $value === '' ? $this->country = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->country = $value : parent::assignMember($name, $value)),
            'line1' => $value === '' ? $this->line1 = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->line1 = $value : parent::assignMember($name, $value)),
            'line2' => $value === '' ? $this->line2 = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->line2 = $value : parent::assignMember($name, $value)),
            'postal_code' => $value === '' ? $this->postal_code = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->postal_code = $value : parent::assignMember($name, $value)),
            'state' => $value === '' ? $this->state = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->state = $value : parent::assignMember($name, $value)),
            default => parent::assignMember($name, $value),
        };
    }
}
