<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Pix\Option1;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Pix\Option1\{
    MandateOptionsAmountIncludesIof, MandateOptionsAmountType, MandateOptionsPaymentSchedule
};

final class MandateOptions extends DTO
{
    public int $amount;

    public MandateOptionsAmountIncludesIof $amount_includes_iof;

    public MandateOptionsAmountType $amount_type;

    public string $currency;

    #[Length(max: 5000)]
    public string $end_date;

    public MandateOptionsPaymentSchedule $payment_schedule;

    #[Length(max: 35)]
    public string $reference;

    #[Length(max: 5000)]
    public string $start_date;
}
