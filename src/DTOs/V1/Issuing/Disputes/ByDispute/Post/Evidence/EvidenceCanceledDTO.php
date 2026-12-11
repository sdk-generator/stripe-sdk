<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post\Evidence;

/**
 * canceled
 */
final class EvidenceCanceledDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'cancellation_reason' => [
            'maxLength' => 2500,
        ],
        'explanation' => [
            'maxLength' => 2500,
        ],
        'product_description' => [
            'maxLength' => 2500,
        ],
    ];

    public string|\SDKGenerator\Runtime\Clear $additional_documentation;
    /**
     * Format: unix-time
     */
    public int|\SDKGenerator\Runtime\Clear $canceled_at;
    public bool|\SDKGenerator\Runtime\Clear $cancellation_policy_provided;
    public string|\SDKGenerator\Runtime\Clear $cancellation_reason {
        set {
            $this->assigning('cancellation_reason', $value);
            $this->cancellation_reason = $value;
        }
    }
    /**
     * Format: unix-time
     */
    public int|\SDKGenerator\Runtime\Clear $expected_at;
    public string|\SDKGenerator\Runtime\Clear $explanation {
        set {
            $this->assigning('explanation', $value);
            $this->explanation = $value;
        }
    }
    public string|\SDKGenerator\Runtime\Clear $product_description {
        set {
            $this->assigning('product_description', $value);
            $this->product_description = $value;
        }
    }
    public \StripeSDK\Enums\ProductType\EvidenceCanceledEnum $product_type;
    public \StripeSDK\Enums\ReturnStatus\EvidenceCanceledEnum $return_status;
    /**
     * Format: unix-time
     */
    public int|\SDKGenerator\Runtime\Clear $returned_at;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'additional_documentation' => $value === '' ? $this->additional_documentation = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->additional_documentation = $value : parent::assignMember($name, $value)),
            'canceled_at' => $value === '' ? $this->canceled_at = \SDKGenerator\Runtime\Clear::Value : (is_int($value) ? $this->canceled_at = $value : parent::assignMember($name, $value)),
            'cancellation_policy_provided' => $value === '' ? $this->cancellation_policy_provided = \SDKGenerator\Runtime\Clear::Value : (is_bool($value) ? $this->cancellation_policy_provided = $value : parent::assignMember($name, $value)),
            'cancellation_reason' => $value === '' ? $this->cancellation_reason = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->cancellation_reason = $value : parent::assignMember($name, $value)),
            'expected_at' => $value === '' ? $this->expected_at = \SDKGenerator\Runtime\Clear::Value : (is_int($value) ? $this->expected_at = $value : parent::assignMember($name, $value)),
            'explanation' => $value === '' ? $this->explanation = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->explanation = $value : parent::assignMember($name, $value)),
            'product_description' => $value === '' ? $this->product_description = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->product_description = $value : parent::assignMember($name, $value)),
            'product_type' => is_string($value) ? $this->product_type = \StripeSDK\Enums\ProductType\EvidenceCanceledEnum::from($value) : parent::assignMember($name, $value),
            'return_status' => is_string($value) ? $this->return_status = \StripeSDK\Enums\ReturnStatus\EvidenceCanceledEnum::from($value) : parent::assignMember($name, $value),
            'returned_at' => $value === '' ? $this->returned_at = \SDKGenerator\Runtime\Clear::Value : (is_int($value) ? $this->returned_at = $value : parent::assignMember($name, $value)),
            default => parent::assignMember($name, $value),
        };
    }
}
