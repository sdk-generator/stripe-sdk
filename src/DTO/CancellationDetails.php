<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Feedback, Reason};

final class CancellationDetails extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $comment;

    public ?Feedback $feedback;

    public string|BillingFeedbackOption|null $feedback_option;

    public ?Reason $reason;
}
