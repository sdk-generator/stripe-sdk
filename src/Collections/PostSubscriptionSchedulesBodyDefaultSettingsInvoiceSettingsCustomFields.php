<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\SubscriptionSchedules\Post\DefaultSettings\InvoiceSettings\CustomFields\Item;
use \TypedArray\TypedCollection;

final class PostSubscriptionSchedulesBodyDefaultSettingsInvoiceSettingsCustomFields extends TypedCollection
{
    protected Item $type;
}
