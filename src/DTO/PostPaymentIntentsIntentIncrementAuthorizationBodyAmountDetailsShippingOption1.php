<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostPaymentIntentsIntentIncrementAuthorizationBodyAmountDetailsShippingOption1 extends DTO
{
    public int|string $amount;

    public string $from_postal_code;

    public string $to_postal_code;
}
