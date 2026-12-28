<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\BillingPortal\Configurations\ByConfiguration\Post\Features\SubscriptionUpdate;

use \StripeSDK\DTOs\V1\BillingPortal\Configurations\ByConfiguration\Post\Features\SubscriptionUpdate\Products\Item;
use \TypedArray\TypedCollection;

final class Products extends TypedCollection
{
    protected Item $type;
}
