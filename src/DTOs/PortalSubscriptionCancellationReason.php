<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PortalSubscriptionCancellationReason\{FeedbackOptions, Options};

final class PortalSubscriptionCancellationReason extends DTO
{
    #[Required]
    public bool $enabled;

    public ?FeedbackOptions $feedback_options;

    #[Required]
    public Options $options;
}
