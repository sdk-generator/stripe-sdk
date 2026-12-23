<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PaymentLinksResourceCardRestrictionsBrandsBlockedItem;
use \TypedArray\TypedCollection;

final class PaymentPagesPrivateCardPaymentMethodOptionsResourceRestrictionsBrandsBlocked extends TypedCollection
{
    protected PaymentLinksResourceCardRestrictionsBrandsBlockedItem $type;
}
