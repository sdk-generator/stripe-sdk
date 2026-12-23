<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostSubscriptionsBodyAddInvoiceItemsItem;
use \TypedArray\TypedCollection;

final class PostSubscriptionsBodyAddInvoiceItems extends TypedCollection
{
    protected PostSubscriptionsBodyAddInvoiceItemsItem $type;
}
