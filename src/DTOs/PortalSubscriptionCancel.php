<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Mode4, ProrationBehavior};

final class PortalSubscriptionCancel extends DTO
{
    #[Required]
    public PortalSubscriptionCancellationReason $cancellation_reason;

    #[Required]
    public bool $enabled;

    #[Required]
    public Mode4 $mode;

    #[Required]
    public ProrationBehavior $proration_behavior;
}
