<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\InvoiceSettings\CustomFields\Item;
use \TypedArray\TypedCollection;

final class PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyInvoiceSettingsCustomFields extends TypedCollection
{
    protected Item $type;
}
