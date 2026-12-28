<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Invoices\CreatePreview\Post\SubscriptionDetails;

use \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\SubscriptionDetails\BillingSchedules\Item;
use \TypedArray\TypedCollection;

final class BillingSchedules extends TypedCollection
{
    protected Item $type;
}
