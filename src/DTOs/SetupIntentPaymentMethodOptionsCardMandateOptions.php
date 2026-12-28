<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\SetupIntentPaymentMethodOptionsCardMandateOptions\SupportedTypes;
use \StripeSDK\Enums\{InvoiceMandateOptionsCardAmountType, PaymentMethodOptionsCardMandateOptionsInterval};

final class SetupIntentPaymentMethodOptionsCardMandateOptions extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public InvoiceMandateOptionsCardAmountType $amount_type;

    #[Required]
    public string $currency;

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

    public ?SupportedTypes $supported_types;
}
