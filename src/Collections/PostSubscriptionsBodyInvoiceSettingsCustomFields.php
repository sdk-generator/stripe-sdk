<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Subscriptions\Post\InvoiceSettings\CustomFields\Item;
use \TypedArray\TypedCollection;

final class PostSubscriptionsBodyInvoiceSettingsCustomFields extends TypedCollection
{
    protected Item $type;
}
