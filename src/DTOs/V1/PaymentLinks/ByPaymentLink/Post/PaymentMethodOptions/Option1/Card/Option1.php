<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\PaymentMethodOptions\Option1\Card;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\PaymentMethodOptions\Option1\Card\Option1\Restrictions\Option1 as RestrictionsOption1;

final class Option1 extends DTO
{
    public string|RestrictionsOption1 $restrictions;
}
