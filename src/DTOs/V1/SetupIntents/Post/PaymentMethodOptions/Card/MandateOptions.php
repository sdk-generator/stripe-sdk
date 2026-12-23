<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\Post\PaymentMethodOptions\Card;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostSetupIntentsBodyPaymentMethodOptionsCardMandateOptionsSupportedTypes;
use \StripeSDK\Enums\{AmountType, Interval4};

final class MandateOptions extends DTO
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

    public PostSetupIntentsBodyPaymentMethodOptionsCardMandateOptionsSupportedTypes $supported_types;
}
