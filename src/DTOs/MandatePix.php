<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{MandatePixAmountIncludesIof, MandatePixAmountType, MandatePixPaymentSchedule};

final class MandatePix extends DTO
{
    public MandatePixAmountIncludesIof $amount_includes_iof;

    public MandatePixAmountType $amount_type;

    #[Length(max: 5000)]
    public string $end_date;

    public MandatePixPaymentSchedule $payment_schedule;

    #[Length(max: 5000)]
    public string $reference;

    #[Length(max: 5000)]
    public string $start_date;
}
