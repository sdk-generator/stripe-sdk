<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{AmountType, PaymentSchedule2, Purpose2};

final class MandatePayto extends DTO
{
    public ?int $amount;

    #[Required]
    public AmountType $amount_type;

    #[Length(max: 5000), NullableField]
    public ?string $end_date;

    #[Required]
    public PaymentSchedule2 $payment_schedule;

    public ?int $payments_per_period;

    public ?Purpose2 $purpose;

    #[Length(max: 5000), NullableField]
    public ?string $start_date;
}
