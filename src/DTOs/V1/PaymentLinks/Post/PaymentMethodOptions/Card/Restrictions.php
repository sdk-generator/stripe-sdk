<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\Post\PaymentMethodOptions\Card;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\PaymentLinks\Post\PaymentMethodOptions\Card\Restrictions\BrandsBlocked;

final class Restrictions extends DTO
{
    public BrandsBlocked $brands_blocked;
}
