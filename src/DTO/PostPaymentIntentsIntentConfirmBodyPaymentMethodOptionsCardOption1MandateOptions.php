<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsCardOption1MandateOptionsSupportedTypes;
use \StripeSDK\Enums\{AmountType, Interval4};

final class PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsCardOption1MandateOptions extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public AmountType $amount_type;

    #[Length(max: 200)]
    public string $description;

    public int $end_date;

    #[Required]
    public Interval4 $interval;

    public int $interval_count;

    #[Required, Length(max: 80)]
    public string $reference;

    #[Required]
    public int $start_date;

    public PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsCardOption1MandateOptionsSupportedTypes $supported_types;
}
