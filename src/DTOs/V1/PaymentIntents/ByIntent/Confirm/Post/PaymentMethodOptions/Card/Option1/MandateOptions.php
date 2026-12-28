<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card\Option1;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card\Option1\MandateOptions\SupportedTypes;
use \StripeSDK\Enums\{InvoiceMandateOptionsCardAmountType, PaymentMethodOptionsCardMandateOptionsInterval};

final class MandateOptions extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public InvoiceMandateOptionsCardAmountType $amount_type;

    #[Length(max: 200)]
    public string $description;

    public int $end_date;

    #[Required]
    public PaymentMethodOptionsCardMandateOptionsInterval $interval;

    public int $interval_count;

    #[Required, Length(max: 80)]
    public string $reference;

    #[Required]
    public int $start_date;

    public SupportedTypes $supported_types;
}
