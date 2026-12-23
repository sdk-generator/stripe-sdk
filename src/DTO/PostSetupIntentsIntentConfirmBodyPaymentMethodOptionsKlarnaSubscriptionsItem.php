<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Interval5;

final class PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsKlarnaSubscriptionsItem extends DTO
{
    #[Required]
    public Interval5 $interval;

    public int $interval_count;

    #[Length(max: 255)]
    public string $name;

    #[Required]
    public PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsKlarnaSubscriptionsItemNextBilling $next_billing;

    #[Required, Length(max: 255)]
    public string $reference;
}
