<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\Post\AddInvoiceItems\Item;
use \TypedArray\TypedCollection;

final class PostCustomersCustomerSubscriptionsBodyAddInvoiceItems extends TypedCollection
{
    protected Item $type;
}
