<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Treasury\OutboundTransfers\Post;

/**
 * payment_method_options
 *
 * Hash describing payment method configuration details.
 */
final class MethodOptionsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Treasury\OutboundTransfers\Post\DestinationPaymentMethodOptions\BankAccountDTO|\SDKGenerator\Runtime\Clear $us_bank_account;
}
