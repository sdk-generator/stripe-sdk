<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\BacsDebit;

/**
 * payment_method_options_mandate_options_param
 */
final class MandateOptionsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\BacsDebit\MandateOptions\ReferencePrefixDTO $reference_prefix;
}
