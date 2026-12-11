<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\OutboundPayments\Post;

/**
 * payment_method_data
 *
 * Hash used to generate the PaymentMethod to be used for this OutboundPayment. Exclusive with `destination_payment_method`.
 */
final class MethodDataDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public \StripeSDK\DTOs\V1\Treasury\OutboundPayments\Post\DestinationPaymentMethodData\BillingDetailsDTO $billing_details;
    public string $financial_account;
    public \StripeSDK\DTOs\V1\Treasury\OutboundPayments\Post\DestinationPaymentMethodData\DataMetadataMap $metadata;
    public \StripeSDK\Enums\Type\PaymentsPaymentMethodDetailsEnum $type;
    public \StripeSDK\DTOs\V1\Treasury\OutboundPayments\Post\DestinationPaymentMethodData\BankAccountDTO $us_bank_account;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'financial_account' => is_string($value) ? $this->financial_account = $value : parent::assignMember($name, $value),
            'metadata' => $value instanceof \stdClass ? $this->metadata = new \StripeSDK\DTOs\V1\Treasury\OutboundPayments\Post\DestinationPaymentMethodData\DataMetadataMap($value) : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = \StripeSDK\Enums\Type\PaymentsPaymentMethodDetailsEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
