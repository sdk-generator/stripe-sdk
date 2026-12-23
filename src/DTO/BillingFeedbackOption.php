<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Status7;

final class BillingFeedbackOption extends DTO
{
    #[Required, Length(max: 5000)]
    public string $description;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'billing.feedback_option';

    #[Required]
    public Status7 $status;

    #[Required]
    public FeedbackOptionsStatusTransitions $status_transitions;
}
