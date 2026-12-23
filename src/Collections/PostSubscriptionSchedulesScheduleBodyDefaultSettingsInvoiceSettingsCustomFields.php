<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\DefaultSettings\InvoiceSettings\CustomFields\Item;
use \TypedArray\TypedCollection;

final class PostSubscriptionSchedulesScheduleBodyDefaultSettingsInvoiceSettingsCustomFields extends TypedCollection
{
    protected Item $type;
}
