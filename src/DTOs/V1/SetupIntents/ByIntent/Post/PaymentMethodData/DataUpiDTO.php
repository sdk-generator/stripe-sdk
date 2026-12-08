<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData;

/**
 * param
 */
final class DataUpiDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodData\Upi\MandateOptionsDTO $mandate_options;
}
