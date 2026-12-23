<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Subscription;
use \TypedArray\TypedCollection;

final class CustomerSubscriptionsData extends TypedCollection
{
    protected Subscription $type;
}
