<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Subscriptions\BySubscriptionExposedId\Delete;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Feedback2;

final class CancellationDetails extends DTO
{
    public string $comment;

    public Feedback2 $feedback;

    #[Length(max: 5000)]
    public string $feedback_option;
}
