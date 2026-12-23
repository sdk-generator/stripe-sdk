<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Mode4, ProrationBehavior};

final class PostBillingPortalConfigurationsBodyFeaturesSubscriptionCancel extends DTO
{
    public PostBillingPortalConfigurationsBodyFeaturesSubscriptionCancelCancellationReason $cancellation_reason;

    #[Required]
    public bool $enabled;

    public Mode4 $mode;

    public ProrationBehavior $proration_behavior;
}
