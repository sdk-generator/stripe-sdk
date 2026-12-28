<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\PaymentLinks\Post\PaymentMethodOptions\Card\Restrictions;

use \StripeSDK\Enums\PaymentLinksResourceCardRestrictionsBrandsBlocked;
use \TypedArray\TypedMap;

final class BrandsBlocked extends TypedMap
{
    protected PaymentLinksResourceCardRestrictionsBrandsBlocked $type;
}
