<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\SetupIntents\ByIntent\Post;

use \StripeSDK\Enums\V1\SetupIntents\ByIntent\Post\AllowedPaymentMethodTypes\Item;
use \TypedArray\TypedMap;

final class AllowedPaymentMethodTypes extends TypedMap
{
    protected Item $type;
}
