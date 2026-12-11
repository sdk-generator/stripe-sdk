<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Charges\ByCharge\Dispute\Post\Evidence\EnhancedEvidence\VisaCompellingEvidence3;

/**
 * visa_compelling_evidence3_prior_undisputed_transaction
 */
final class UndisputedTransactionsDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'charge',
    ];

    protected const array VALIDATION = [
        'charge' => [
            'maxLength' => 5000,
        ],
        'customer_account_id' => [
            'maxLength' => 5000,
        ],
        'customer_device_fingerprint' => [
            'maxLength' => 5000,
        ],
        'customer_device_id' => [
            'maxLength' => 5000,
        ],
        'customer_email_address' => [
            'maxLength' => 5000,
        ],
        'customer_purchase_ip' => [
            'maxLength' => 5000,
        ],
        'product_description' => [
            'maxLength' => 5000,
        ],
    ];

    public string $charge {
        set {
            $this->assigning('charge', $value);
            $this->charge = $value;
        }
    }
    public string|\SDKGenerator\Runtime\Clear $customer_account_id {
        set {
            $this->assigning('customer_account_id', $value);
            $this->customer_account_id = $value;
        }
    }
    public string|\SDKGenerator\Runtime\Clear $customer_device_fingerprint {
        set {
            $this->assigning('customer_device_fingerprint', $value);
            $this->customer_device_fingerprint = $value;
        }
    }
    public string|\SDKGenerator\Runtime\Clear $customer_device_id {
        set {
            $this->assigning('customer_device_id', $value);
            $this->customer_device_id = $value;
        }
    }
    public string|\SDKGenerator\Runtime\Clear $customer_email_address {
        set {
            $this->assigning('customer_email_address', $value);
            $this->customer_email_address = $value;
        }
    }
    public string|\SDKGenerator\Runtime\Clear $customer_purchase_ip {
        set {
            $this->assigning('customer_purchase_ip', $value);
            $this->customer_purchase_ip = $value;
        }
    }
    public string|\SDKGenerator\Runtime\Clear $product_description {
        set {
            $this->assigning('product_description', $value);
            $this->product_description = $value;
        }
    }
    public \StripeSDK\DTOs\V1\Charges\ByCharge\Dispute\Post\Evidence\EnhancedEvidence\VisaCompellingEvidence3\PriorUndisputedTransactionsItem\ShippingAddressDTO $shipping_address;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'charge' => is_string($value) ? $this->charge = $value : parent::assignMember($name, $value),
            'customer_account_id' => $value === '' ? $this->customer_account_id = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->customer_account_id = $value : parent::assignMember($name, $value)),
            'customer_device_fingerprint' => $value === '' ? $this->customer_device_fingerprint = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->customer_device_fingerprint = $value : parent::assignMember($name, $value)),
            'customer_device_id' => $value === '' ? $this->customer_device_id = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->customer_device_id = $value : parent::assignMember($name, $value)),
            'customer_email_address' => $value === '' ? $this->customer_email_address = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->customer_email_address = $value : parent::assignMember($name, $value)),
            'customer_purchase_ip' => $value === '' ? $this->customer_purchase_ip = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->customer_purchase_ip = $value : parent::assignMember($name, $value)),
            'product_description' => $value === '' ? $this->product_description = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->product_description = $value : parent::assignMember($name, $value)),
            default => parent::assignMember($name, $value),
        };
    }
}
