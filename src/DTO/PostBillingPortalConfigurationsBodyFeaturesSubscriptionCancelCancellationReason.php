<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostBillingPortalConfigurationsBodyFeaturesSubscriptionCancelCancellationReasonOptions, StringMap
};

final class PostBillingPortalConfigurationsBodyFeaturesSubscriptionCancelCancellationReason extends DTO
{
    #[Required]
    public bool $enabled;

    public StringMap|string $feedback_options;

    #[Required]
    public PostBillingPortalConfigurationsBodyFeaturesSubscriptionCancelCancellationReasonOptions|string $options;
}
