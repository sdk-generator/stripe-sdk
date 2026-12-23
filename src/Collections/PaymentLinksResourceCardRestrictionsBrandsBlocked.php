<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\BrandsBlocked;
use \TypedArray\TypedCollection;

final class PaymentLinksResourceCardRestrictionsBrandsBlocked extends TypedCollection
{
    protected BrandsBlocked $type;
}
