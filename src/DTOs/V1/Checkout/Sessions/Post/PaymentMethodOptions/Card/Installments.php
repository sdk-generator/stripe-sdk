<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\Card;

use \SDKRuntime\Models\DTO;

final class Installments extends DTO
{
    public bool $enabled;
}
