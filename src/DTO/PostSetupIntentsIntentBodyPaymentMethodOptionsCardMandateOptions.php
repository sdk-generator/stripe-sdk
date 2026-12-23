<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostSetupIntentsIntentBodyPaymentMethodOptionsCardMandateOptionsSupportedTypes;
use \StripeSDK\Enums\{AmountType, Interval4};

final class PostSetupIntentsIntentBodyPaymentMethodOptionsCardMandateOptions extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public AmountType $amount_type;

    #[Required]
    public string $currency;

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

    public PostSetupIntentsIntentBodyPaymentMethodOptionsCardMandateOptionsSupportedTypes $supported_types;
}
