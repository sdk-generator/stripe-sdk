<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\SubscriptionScheduleAddInvoiceItem;
use \TypedArray\TypedCollection;

final class SubscriptionSchedulePhaseConfigurationAddInvoiceItems extends TypedCollection
{
    protected SubscriptionScheduleAddInvoiceItem $type;
}
