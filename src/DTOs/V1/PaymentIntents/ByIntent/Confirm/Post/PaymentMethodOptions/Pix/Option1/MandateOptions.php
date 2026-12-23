<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Pix\Option1;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{AmountIncludesIof, AmountType, PaymentSchedule3};

final class MandateOptions extends DTO
{
    public int $amount;

    public AmountIncludesIof $amount_includes_iof;

    public AmountType $amount_type;

    public string $currency;

    #[Length(max: 5000)]
    public string $end_date;

    public PaymentSchedule3 $payment_schedule;

    #[Length(max: 35)]
    public string $reference;

    #[Length(max: 5000)]
    public string $start_date;
}
