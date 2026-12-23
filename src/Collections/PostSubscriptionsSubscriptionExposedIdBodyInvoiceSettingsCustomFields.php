<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Subscriptions\BySubscriptionExposedId\Post\InvoiceSettings\CustomFields\Item;
use \TypedArray\TypedCollection;

final class PostSubscriptionsSubscriptionExposedIdBodyInvoiceSettingsCustomFields extends TypedCollection
{
    protected Item $type;
}
