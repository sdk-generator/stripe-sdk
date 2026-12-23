<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Configurations\Post\Features;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\BillingPortal\Configurations\Post\Features\SubscriptionCancel\CancellationReason;
use \StripeSDK\Enums\{Mode4, ProrationBehavior};

final class SubscriptionCancel extends DTO
{
    public CancellationReason $cancellation_reason;

    #[Required]
    public bool $enabled;

    public Mode4 $mode;

    public ProrationBehavior $proration_behavior;
}
