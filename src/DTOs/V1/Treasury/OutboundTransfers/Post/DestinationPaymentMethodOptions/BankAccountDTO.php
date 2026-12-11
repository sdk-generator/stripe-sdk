<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\OutboundTransfers\Post\DestinationPaymentMethodOptions;

/**
 * payment_method_options_param
 */
final class BankAccountDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Enums\Network\PaymentsPaymentMethodDetailsUsBankAccountEnum $network;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'network' => is_string($value) ? $this->network = \StripeSDK\Enums\Network\PaymentsPaymentMethodDetailsUsBankAccountEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
