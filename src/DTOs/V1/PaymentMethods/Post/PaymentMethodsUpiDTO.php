<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethods\Post;

/**
 * param
 *
 * If this is a `upi` PaymentMethod, this hash contains details about the UPI payment method.
 */
final class PaymentMethodsUpiDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\PaymentMethods\Post\Upi\MandateOptionsDTO $mandate_options;
}
