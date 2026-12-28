<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Invoices\CreatePreview\Post\SubscriptionDetails\BillingSchedules\Item;

use \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\SubscriptionDetails\BillingSchedules\Item\AppliesTo\Item;
use \TypedArray\TypedCollection;

final class AppliesTo extends TypedCollection
{
    protected Item $type;
}
