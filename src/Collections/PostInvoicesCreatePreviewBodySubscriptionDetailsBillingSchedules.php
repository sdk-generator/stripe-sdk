<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\SubscriptionDetails\BillingSchedules\Item;
use \TypedArray\TypedCollection;

final class PostInvoicesCreatePreviewBodySubscriptionDetailsBillingSchedules extends TypedCollection
{
    protected Item $type;
}
