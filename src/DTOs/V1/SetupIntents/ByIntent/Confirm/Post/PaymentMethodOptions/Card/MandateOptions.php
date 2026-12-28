<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Card\MandateOptions\SupportedTypes;
use \StripeSDK\Enums\{InvoiceMandateOptionsCardAmountType, PaymentMethodOptionsCardMandateOptionsInterval};

final class MandateOptions extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public InvoiceMandateOptionsCardAmountType $amount_type;

    #[Required]
    public string $currency;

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
