<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post;

/**
 * payment_intent_data_update_params
 *
 * A subset of parameters to be passed to PaymentIntent creation for Checkout Sessions in `payment` mode.
 */
final class IntentDataDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'description' => [
            'maxLength' => 1000,
        ],
        'statement_descriptor' => [
            'maxLength' => 22,
        ],
        'statement_descriptor_suffix' => [
            'maxLength' => 22,
        ],
        'transfer_group' => [
            'maxLength' => 5000,
        ],
    ];

    public string|\SDKGenerator\Runtime\Clear $description {
        set {
            $this->assigning('description', $value);
            $this->description = $value;
        }
    }
    public \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\PaymentIntentData\DataMetadataMap|\SDKGenerator\Runtime\Clear $metadata;
    public \StripeSDK\Enums\SetupFutureUsage\ByIntentEnum $setup_future_usage;
    public string|\SDKGenerator\Runtime\Clear $statement_descriptor {
        set {
            $this->assigning('statement_descriptor', $value);
            $this->statement_descriptor = $value;
        }
    }
    public string|\SDKGenerator\Runtime\Clear $statement_descriptor_suffix {
        set {
            $this->assigning('statement_descriptor_suffix', $value);
            $this->statement_descriptor_suffix = $value;
        }
    }
    public string|\SDKGenerator\Runtime\Clear $transfer_group {
        set {
            $this->assigning('transfer_group', $value);
            $this->transfer_group = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'description' => $value === '' ? $this->description = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->description = $value : parent::assignMember($name, $value)),
            'metadata' => $value === '' ? $this->metadata = \SDKGenerator\Runtime\Clear::Value : ($value instanceof \stdClass ? $this->metadata = new \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\PaymentIntentData\DataMetadataMap($value) : parent::assignMember($name, $value)),
            'setup_future_usage' => is_string($value) ? $this->setup_future_usage = \StripeSDK\Enums\SetupFutureUsage\ByIntentEnum::from($value) : parent::assignMember($name, $value),
            'statement_descriptor' => $value === '' ? $this->statement_descriptor = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->statement_descriptor = $value : parent::assignMember($name, $value)),
            'statement_descriptor_suffix' => $value === '' ? $this->statement_descriptor_suffix = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->statement_descriptor_suffix = $value : parent::assignMember($name, $value)),
            'transfer_group' => $value === '' ? $this->transfer_group = \SDKGenerator\Runtime\Clear::Value : (is_string($value) ? $this->transfer_group = $value : parent::assignMember($name, $value)),
            default => parent::assignMember($name, $value),
        };
    }
}
