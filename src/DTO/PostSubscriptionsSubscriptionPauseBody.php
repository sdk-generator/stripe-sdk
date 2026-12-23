<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\{InvoicingBehavior, Type105};

final class PostSubscriptionsSubscriptionPauseBody extends DTO
{
    public PostSubscriptionsSubscriptionPauseBodyBillFor $bill_for;

    public StringMap $expand;

    public InvoicingBehavior $invoicing_behavior;

    public Type105 $type;
}
