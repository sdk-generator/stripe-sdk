<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Configurations\ByConfiguration\Post\Features;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\BillingPortal\Configurations\ByConfiguration\Post\Features\SubscriptionCancel\CancellationReason;
use \StripeSDK\Enums\{PortalSubscriptionCancelMode, PortalSubscriptionCancelProrationBehavior};

final class SubscriptionCancel extends DTO
{
    public CancellationReason $cancellation_reason;

    public bool $enabled;

    public PortalSubscriptionCancelMode $mode;

    public PortalSubscriptionCancelProrationBehavior $proration_behavior;
}
