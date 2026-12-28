<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\SubscriptionSchedules\BySchedule\Post\Phases\Item;

use \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\Phases\Item\AddInvoiceItems\Item;
use \TypedArray\TypedCollection;

final class AddInvoiceItems extends TypedCollection
{
    protected Item $type;
}
