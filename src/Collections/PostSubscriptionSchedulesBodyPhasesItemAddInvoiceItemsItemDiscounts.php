<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\SubscriptionSchedules\Post\Phases\Item\AddInvoiceItems\Item\Discounts\Item;
use \TypedArray\TypedCollection;

final class PostSubscriptionSchedulesBodyPhasesItemAddInvoiceItemsItemDiscounts extends TypedCollection
{
    protected Item $type;
}
