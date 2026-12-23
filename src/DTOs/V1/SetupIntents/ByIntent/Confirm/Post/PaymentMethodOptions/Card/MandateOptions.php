<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsCardMandateOptionsSupportedTypes;
use \StripeSDK\Enums\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card\{
    MandateOptionsAmountType, MandateOptionsInterval
};

final class MandateOptions extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public MandateOptionsAmountType $amount_type;

    #[Required]
    public string $currency;

    #[Length(max: 200)]
    public string $description;

    public int $end_date;

    #[Required]
    public MandateOptionsInterval $interval;

    public int $interval_count;

    #[Required, Length(max: 80)]
    public string $reference;

    #[Required]
    public int $start_date;

    public PostSetupIntentsIntentConfirmBodyPaymentMethodOptionsCardMandateOptionsSupportedTypes $supported_types;
}
