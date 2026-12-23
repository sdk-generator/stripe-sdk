<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\Post\PaymentMethodOptions\Card;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostPaymentLinksBodyPaymentMethodOptionsCardRestrictionsBrandsBlocked;

final class Restrictions extends DTO
{
    public PostPaymentLinksBodyPaymentMethodOptionsCardRestrictionsBrandsBlocked $brands_blocked;
}
