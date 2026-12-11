<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\Post;

/**
 * transfer_data_creation_params
 *
 * The parameters that you can use to automatically create a Transfer.
 * Learn more about the [use case for connected accounts](https://docs.stripe.com/payments/connected-accounts).
 */
final class TransferDataDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'destination',
    ];

    protected const array VALIDATION = [
        'description' => [
            'maxLength' => 5000,
        ],
    ];

    public int $amount;
    public string $description {
        set {
            $this->assigning('description', $value);
            $this->description = $value;
        }
    }
    public string $destination;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\TransferData\DataMetadataMap|\SDKGenerator\Runtime\Clear $metadata;
    public \StripeSDK\DTOs\V1\PaymentIntents\Post\TransferData\PaymentDataDTO $payment_data;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'amount' => is_int($value) ? $this->amount = $value : parent::assignMember($name, $value),
            'description' => is_string($value) ? $this->description = $value : parent::assignMember($name, $value),
            'destination' => is_string($value) ? $this->destination = $value : parent::assignMember($name, $value),
            'metadata' => $value === '' ? $this->metadata = \SDKGenerator\Runtime\Clear::Value : ($value instanceof \stdClass ? $this->metadata = new \StripeSDK\DTOs\V1\PaymentIntents\Post\TransferData\DataMetadataMap($value) : parent::assignMember($name, $value)),
            default => parent::assignMember($name, $value),
        };
    }
}
