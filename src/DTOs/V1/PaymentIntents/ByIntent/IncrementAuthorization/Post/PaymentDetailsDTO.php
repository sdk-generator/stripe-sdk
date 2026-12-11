<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\IncrementAuthorization\Post;

/**
 * payment_details_order_customer_reference_param
 *
 * Provides industry-specific information about the charge.
 */
final class PaymentDetailsDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'customer_reference' => [
            'maxLength' => 5000,
        ],
        'order_reference' => [
            'maxLength' => 5000,
        ],
    ];

    public string|\SDKGenerator\Runtime\Clear $customer_reference {
        set {
            $this->assigning('customer_reference', $value);
            $this->customer_reference = $value;
        }
    }
    public string|\SDKGenerator\Runtime\Clear $order_reference {
        set {
            $this->assigning('order_reference', $value);
            $this->order_reference = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'customer_reference' => $value === '' ? $this->customer_reference = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->customer_reference = $value : parent::assignMember($name, $value)),
            'order_reference' => $value === '' ? $this->order_reference = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->order_reference = $value : parent::assignMember($name, $value)),
            default => parent::assignMember($name, $value),
        };
    }
}
