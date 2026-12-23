<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    PaymentIntentPaymentMethodOptionsMandateOptionsPaytoAmountType,
    PaymentIntentPaymentMethodOptionsMandateOptionsPaytoPaymentSchedule,
    PaymentIntentPaymentMethodOptionsMandateOptionsPaytoPurpose
};

final class PaymentIntentPaymentMethodOptionsMandateOptionsPayto extends DTO
{
    public ?int $amount;

    public ?PaymentIntentPaymentMethodOptionsMandateOptionsPaytoAmountType $amount_type;

    #[Length(max: 5000), NullableField]
    public ?string $end_date;

    public ?PaymentIntentPaymentMethodOptionsMandateOptionsPaytoPaymentSchedule $payment_schedule;

    public ?int $payments_per_period;

    public ?PaymentIntentPaymentMethodOptionsMandateOptionsPaytoPurpose $purpose;
}
