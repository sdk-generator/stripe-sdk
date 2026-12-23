<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentLinks\Post\PaymentMethodOptions\Card\Restrictions;

final class Card extends DTO
{
    public Restrictions $restrictions;
}
