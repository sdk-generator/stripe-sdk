<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PaymentMethodOptionsCardMandateOptionsSupportedTypes;
use \StripeSDK\Enums\{PaymentMethodOptionsCardMandateOptionsAmountType, PaymentMethodOptionsCardMandateOptionsInterval};

final class PaymentMethodOptionsCardMandateOptions extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public PaymentMethodOptionsCardMandateOptionsAmountType $amount_type;

    #[Length(max: 200), NullableField]
    public ?string $description;

    public ?int $end_date;

    #[Required]
    public PaymentMethodOptionsCardMandateOptionsInterval $interval;

    public ?int $interval_count;

    #[Required, Length(max: 80)]
    public string $reference;

    #[Required]
    public int $start_date;

    public ?PaymentMethodOptionsCardMandateOptionsSupportedTypes $supported_types;
}
