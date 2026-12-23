<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\Post\InvoiceSettings\CustomFields\Item;
use \TypedArray\TypedCollection;

final class PostCustomersCustomerSubscriptionsBodyInvoiceSettingsCustomFields extends TypedCollection
{
    protected Item $type;
}
