<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\OutboundPayments\Post;

/**
 * payment_method_options
 *
 * Payment method-specific configuration for this OutboundPayment.
 */
final class MethodOptionsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Treasury\OutboundPayments\Post\DestinationPaymentMethodOptions\BankAccountDTO|\SDKGenerator\Runtime\Clear $us_bank_account;
}
