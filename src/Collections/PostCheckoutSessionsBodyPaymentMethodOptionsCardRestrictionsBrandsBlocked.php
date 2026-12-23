<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PaymentLinksResourceCardRestrictionsBrandsBlockedItem;
use \TypedArray\TypedMap;

final class PostCheckoutSessionsBodyPaymentMethodOptionsCardRestrictionsBrandsBlocked extends TypedMap
{
    protected PaymentLinksResourceCardRestrictionsBrandsBlockedItem $type;
}
