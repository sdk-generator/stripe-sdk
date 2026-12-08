<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\SepaDebitDTO16Variant1;

/**
 * payment_method_options_mandate_options_param
 */
final class MandateOptionsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\SepaDebitDTO16Variant1\MandateOptions\ReferencePrefixDTO $reference_prefix;
}
