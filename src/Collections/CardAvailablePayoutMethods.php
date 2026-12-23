<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\CardAvailablePayoutMethods as CardAvailablePayoutMethods2;
use \TypedArray\TypedCollection;

final class CardAvailablePayoutMethods extends TypedCollection
{
    protected CardAvailablePayoutMethods2 $type;
}
