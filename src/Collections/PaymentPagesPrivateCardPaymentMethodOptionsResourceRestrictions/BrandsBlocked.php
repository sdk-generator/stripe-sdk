<?php
declare(strict_types=1);

namespace StripeSDK\Collections\PaymentPagesPrivateCardPaymentMethodOptionsResourceRestrictions;

use \StripeSDK\Enums\PaymentLinksResourceCardRestrictionsBrandsBlocked;
use \TypedArray\TypedCollection;

final class BrandsBlocked extends TypedCollection
{
    protected PaymentLinksResourceCardRestrictionsBrandsBlocked $type;
}
