<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\TransferData;

/**
 * transfer_data_payment_data_params
 */
final class PaymentDataDTO extends \SDKGenerator\Runtime\DTO
{
    protected const array VALIDATION = [
        'description' => [
            'maxLength' => 5000,
        ],
    ];

    public string $description {
        set {
            $this->assigning('description', $value);
            $this->description = $value;
        }
    }
    public \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\TransferData\PaymentData\DataMetadataMap|\SDKGenerator\Runtime\Clear $metadata;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'description' => is_string($value) ? $this->description = $value : parent::assignMember($name, $value),
            'metadata' => $value === '' ? $this->metadata = \SDKGenerator\Runtime\Clear::Value : ($value instanceof \stdClass ? $this->metadata = new \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Post\TransferData\PaymentData\DataMetadataMap($value) : parent::assignMember($name, $value)),
            default => parent::assignMember($name, $value),
        };
    }
}
