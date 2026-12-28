<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    InvoiceMandateOptionsCardAmountType, InvoiceMandateOptionsPaytoPurpose, MandateOptionsPaytoPaymentSchedule
};

final class MandatePayto extends DTO
{
    public ?int $amount;

    #[Required]
    public InvoiceMandateOptionsCardAmountType $amount_type;

    #[Length(max: 5000), NullableField]
    public ?string $end_date;

    #[Required]
    public MandateOptionsPaytoPaymentSchedule $payment_schedule;

    public ?int $payments_per_period;

    public ?InvoiceMandateOptionsPaytoPurpose $purpose;

    #[Length(max: 5000), NullableField]
    public ?string $start_date;
}
