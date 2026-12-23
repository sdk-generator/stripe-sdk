<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{MandatePaytoAmountType, MandatePaytoPaymentSchedule, MandatePaytoPurpose};

final class MandatePayto extends DTO
{
    public ?int $amount;

    #[Required]
    public MandatePaytoAmountType $amount_type;

    #[Length(max: 5000), NullableField]
    public ?string $end_date;

    #[Required]
    public MandatePaytoPaymentSchedule $payment_schedule;

    public ?int $payments_per_period;

    public ?MandatePaytoPurpose $purpose;

    #[Length(max: 5000), NullableField]
    public ?string $start_date;
}
