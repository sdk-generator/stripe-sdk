<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Subscriptions\BySubscriptionExposedId\Delete;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Subscriptions\BySubscriptionExposedId\Delete\CancellationDetailsFeedback;

final class CancellationDetails extends DTO
{
    public string $comment;

    public CancellationDetailsFeedback $feedback;

    #[Length(max: 5000)]
    public string $feedback_option;
}
