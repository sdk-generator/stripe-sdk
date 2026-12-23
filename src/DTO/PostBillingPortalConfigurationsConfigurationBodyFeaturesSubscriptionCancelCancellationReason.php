<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostBillingPortalConfigurationsConfigurationBodyFeaturesSubscriptionCancelCancellationReasonOptions, StringMap
};

final class PostBillingPortalConfigurationsConfigurationBodyFeaturesSubscriptionCancelCancellationReason extends DTO
{
    #[Required]
    public bool $enabled;

    public StringMap|string $feedback_options;

    public PostBillingPortalConfigurationsConfigurationBodyFeaturesSubscriptionCancelCancellationReasonOptions|string $options;
}
