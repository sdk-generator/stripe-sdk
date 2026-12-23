<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PortalSubscriptionCancellationReasonFeedbackOptions, PortalSubscriptionCancellationReasonOptions
};

final class PortalSubscriptionCancellationReason extends DTO
{
    #[Required]
    public bool $enabled;

    public ?PortalSubscriptionCancellationReasonFeedbackOptions $feedback_options;

    #[Required]
    public PortalSubscriptionCancellationReasonOptions $options;
}
