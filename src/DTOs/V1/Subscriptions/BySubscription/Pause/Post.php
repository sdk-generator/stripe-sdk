<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Subscriptions\BySubscription\Pause;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Subscriptions\BySubscription\Pause\Post\BillFor;
use \StripeSDK\Enums\{InvoicingBehavior, Type105};

final class Post extends DTO
{
    public BillFor $bill_for;

    public StringMap $expand;

    public InvoicingBehavior $invoicing_behavior;

    public Type105 $type;
}
