<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\PaymentMethodOptions\Option1\Card\Option1 as Option12;

final class Option1 extends DTO
{
    public string|Option12 $card;
}
