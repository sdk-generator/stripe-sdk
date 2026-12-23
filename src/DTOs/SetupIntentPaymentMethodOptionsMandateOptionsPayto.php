<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    SetupIntentPaymentMethodOptionsMandateOptionsPaytoAmountType,
    SetupIntentPaymentMethodOptionsMandateOptionsPaytoPaymentSchedule,
    SetupIntentPaymentMethodOptionsMandateOptionsPaytoPurpose
};

final class SetupIntentPaymentMethodOptionsMandateOptionsPayto extends DTO
{
    public ?int $amount;

    public ?SetupIntentPaymentMethodOptionsMandateOptionsPaytoAmountType $amount_type;

    #[Length(max: 5000), NullableField]
    public ?string $end_date;

    public ?SetupIntentPaymentMethodOptionsMandateOptionsPaytoPaymentSchedule $payment_schedule;

    public ?int $payments_per_period;

    public ?SetupIntentPaymentMethodOptionsMandateOptionsPaytoPurpose $purpose;

    #[Length(max: 5000), NullableField]
    public ?string $start_date;
}
