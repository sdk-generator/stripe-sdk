<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Subscriptions\BySubscriptionExposedId\Post\InvoiceSettings;

use \StripeSDK\DTOs\V1\Subscriptions\BySubscriptionExposedId\Post\InvoiceSettings\CustomFields\Item;
use \TypedArray\TypedCollection;

final class CustomFields extends TypedCollection
{
    protected Item $type;
}
