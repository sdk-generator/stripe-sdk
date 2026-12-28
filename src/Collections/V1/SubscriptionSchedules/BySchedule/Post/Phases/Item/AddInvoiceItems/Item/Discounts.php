<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\SubscriptionSchedules\BySchedule\Post\Phases\Item\AddInvoiceItems\Item;

use \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\Phases\Item\AddInvoiceItems\Item\Discounts\Item;
use \TypedArray\TypedCollection;

final class Discounts extends TypedCollection
{
    protected Item $type;
}
