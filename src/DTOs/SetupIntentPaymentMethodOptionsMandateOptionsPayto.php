<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    InvoiceMandateOptionsCardAmountType, InvoiceMandateOptionsPaytoPurpose, MandateOptionsPaytoPaymentSchedule
};

final class SetupIntentPaymentMethodOptionsMandateOptionsPayto extends DTO
{
    public ?int $amount;

    public ?InvoiceMandateOptionsCardAmountType $amount_type;

    #[Length(max: 5000), NullableField]
    public ?string $end_date;

    public ?MandateOptionsPaytoPaymentSchedule $payment_schedule;

    public ?int $payments_per_period;

    public ?InvoiceMandateOptionsPaytoPurpose $purpose;

    #[Length(max: 5000), NullableField]
    public ?string $start_date;
}
