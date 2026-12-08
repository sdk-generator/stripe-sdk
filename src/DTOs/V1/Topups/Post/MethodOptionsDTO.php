<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Topups\Post;

/**
 * payment_method_options_param
 *
 * Payment method-specific configuration for this top-up.
 */
final class MethodOptionsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Topups\Post\PaymentMethodOptions\BankAccountDTO $us_bank_account;
}
