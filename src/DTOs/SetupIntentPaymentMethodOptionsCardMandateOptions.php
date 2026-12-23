<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\SetupIntentPaymentMethodOptionsCardMandateOptionsSupportedTypes;
use \StripeSDK\Enums\{
    SetupIntentPaymentMethodOptionsCardMandateOptionsAmountType,
    SetupIntentPaymentMethodOptionsCardMandateOptionsInterval
};

final class SetupIntentPaymentMethodOptionsCardMandateOptions extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public SetupIntentPaymentMethodOptionsCardMandateOptionsAmountType $amount_type;

    #[Required]
    public string $currency;

    #[Length(max: 200), NullableField]
    public ?string $description;

    public ?int $end_date;

    #[Required]
    public SetupIntentPaymentMethodOptionsCardMandateOptionsInterval $interval;

    public ?int $interval_count;

    #[Required, Length(max: 80)]
    public string $reference;

    #[Required]
    public int $start_date;

    public ?SetupIntentPaymentMethodOptionsCardMandateOptionsSupportedTypes $supported_types;
}
