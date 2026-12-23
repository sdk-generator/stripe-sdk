<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Mode4, ProrationBehavior};

final class PostBillingPortalConfigurationsConfigurationBodyFeaturesSubscriptionCancel extends DTO
{
    public PostBillingPortalConfigurationsConfigurationBodyFeaturesSubscriptionCancelCancellationReason $cancellation_reason;

    public bool $enabled;

    public Mode4 $mode;

    public ProrationBehavior $proration_behavior;
}
