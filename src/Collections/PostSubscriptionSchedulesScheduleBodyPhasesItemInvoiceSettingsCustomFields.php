<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\Phases\Item\InvoiceSettings\CustomFields\Item;
use \TypedArray\TypedCollection;

final class PostSubscriptionSchedulesScheduleBodyPhasesItemInvoiceSettingsCustomFields extends TypedCollection
{
    protected Item $type;
}
