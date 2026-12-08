<?php

declare(strict_types=1);

namespace StripeSDK\DTOs;

/**
 * invoice_payment_method_options_param
 */
final class UpiDTOVariant1DTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\OptionsUpiDTOVariant1\MandateOptionsDTO $mandate_options;
}
