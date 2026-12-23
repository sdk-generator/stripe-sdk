<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\PaymentLinks\ByPaymentLink\Post\PaymentMethodOptions\Option1\Card\Option1\Restrictions\Option1\BrandsBlocked;
use \TypedArray\TypedCollection;

final class PostPaymentLinksPaymentLinkBodyPaymentMethodOptionsOption1CardOption1RestrictionsOption1BrandsBlockedList extends TypedCollection
{
    protected BrandsBlocked $type;
}
