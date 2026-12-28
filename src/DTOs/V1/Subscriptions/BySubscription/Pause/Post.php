<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Subscriptions\BySubscription\Pause;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Subscriptions\BySubscription\Pause\Post\BillFor;
use \StripeSDK\Enums\SubscriptionSchedulesResourcePauseSchedulePauseSettingsInvoicingBehavior;
use \StripeSDK\Enums\V1\Subscriptions\BySubscription\Pause\PostType;

final class Post extends DTO
{
    public BillFor $bill_for;

    public StringMap $expand;

    public SubscriptionSchedulesResourcePauseSchedulePauseSettingsInvoicingBehavior $invoicing_behavior;

    public PostType $type;
}
