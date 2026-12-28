<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\SubscriptionScheduleAddInvoiceItem;
use \TypedArray\TypedCollection;

final class SubscriptionScheduleAddInvoiceItemArray extends TypedCollection
{
    protected SubscriptionScheduleAddInvoiceItem $type;
}
