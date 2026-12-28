<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\PaymentLinks\ByPaymentLink\Post\PaymentMethodOptions\Option1\Card\Option1\Restrictions\Option1;

use \StripeSDK\Enums\V1\PaymentLinks\ByPaymentLink\Post\PaymentMethodOptions\Option1\Card\Option1\Restrictions\Option1\BrandsBlocked\Item;
use \TypedArray\TypedCollection;

final class BrandsBlocked extends TypedCollection
{
    protected Item $type;
}
