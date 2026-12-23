<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\SubscriptionSchedules\Post\Phases\Item\AddInvoiceItems\Item;
use \TypedArray\TypedCollection;

final class PostSubscriptionSchedulesBodyPhasesItemAddInvoiceItems extends TypedCollection
{
    protected Item $type;
}
