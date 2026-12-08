<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions;

/**
 * setup_intent_payment_method_options_param
 */
final class SepaDebitDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions\SepaDebit\MandateOptionsDTO $mandate_options;
}
