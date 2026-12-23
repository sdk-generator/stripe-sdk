<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\Subscription;
use \TypedArray\TypedCollection;

final class GetCustomersCustomerSubscriptionsResponse200Data extends TypedCollection
{
    protected Subscription $type;
}
