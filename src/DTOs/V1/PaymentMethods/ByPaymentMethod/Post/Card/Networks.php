<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethods\ByPaymentMethod\Post\Card;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Preferred2;

final class Networks extends DTO
{
    public Preferred2 $preferred;
}
