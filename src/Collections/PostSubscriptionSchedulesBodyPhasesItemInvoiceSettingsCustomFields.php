<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\SubscriptionSchedules\Post\Phases\Item\InvoiceSettings\CustomFields\Item;
use \TypedArray\TypedCollection;

final class PostSubscriptionSchedulesBodyPhasesItemInvoiceSettingsCustomFields extends TypedCollection
{
    protected Item $type;
}
