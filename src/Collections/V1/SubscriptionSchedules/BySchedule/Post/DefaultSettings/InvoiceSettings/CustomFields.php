<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\SubscriptionSchedules\BySchedule\Post\DefaultSettings\InvoiceSettings;

use \StripeSDK\DTOs\V1\SubscriptionSchedules\BySchedule\Post\DefaultSettings\InvoiceSettings\CustomFields\Item;
use \TypedArray\TypedCollection;

final class CustomFields extends TypedCollection
{
    protected Item $type;
}
