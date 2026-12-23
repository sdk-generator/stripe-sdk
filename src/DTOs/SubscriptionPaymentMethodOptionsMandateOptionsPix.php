<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{AmountIncludesIof, PaymentSchedule3};

final class SubscriptionPaymentMethodOptionsMandateOptionsPix extends DTO
{
    public ?int $amount;

    public ?AmountIncludesIof $amount_includes_iof;

    #[Length(max: 5000), NullableField]
    public ?string $end_date;

    public ?PaymentSchedule3 $payment_schedule;
}
