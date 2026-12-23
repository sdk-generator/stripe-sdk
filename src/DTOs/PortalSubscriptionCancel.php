<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{PortalSubscriptionCancelMode, PortalSubscriptionCancelProrationBehavior};

final class PortalSubscriptionCancel extends DTO
{
    #[Required]
    public PortalSubscriptionCancellationReason $cancellation_reason;

    #[Required]
    public bool $enabled;

    #[Required]
    public PortalSubscriptionCancelMode $mode;

    #[Required]
    public PortalSubscriptionCancelProrationBehavior $proration_behavior;
}
