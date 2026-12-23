<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\Post\AddInvoiceItems\Item\Discounts\Item;
use \TypedArray\TypedCollection;

final class PostCustomersCustomerSubscriptionsBodyAddInvoiceItemsItemDiscounts extends TypedCollection
{
    protected Item $type;
}
