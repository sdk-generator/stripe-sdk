<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Billing;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\FeedbackOptionsStatusTransitions;
use \StripeSDK\Enums\Billing\FeedbackOptionStatus;

final class FeedbackOption extends DTO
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
    public FeedbackOptionStatus $status;

    #[Required]
    public FeedbackOptionsStatusTransitions $status_transitions;
}
