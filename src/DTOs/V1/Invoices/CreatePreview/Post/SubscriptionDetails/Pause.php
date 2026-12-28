<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\SubscriptionDetails;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\SubscriptionDetails\Pause\BillFor;
use \StripeSDK\Enums\SubscriptionSchedulesResourcePauseSchedulePauseSettingsInvoicingBehavior;
use \StripeSDK\Enums\V1\Subscriptions\BySubscription\Pause\PostType;

final class Pause extends DTO
{
    public BillFor $bill_for;

    public SubscriptionSchedulesResourcePauseSchedulePauseSettingsInvoicingBehavior $invoicing_behavior;

    public PostType $type;
}
