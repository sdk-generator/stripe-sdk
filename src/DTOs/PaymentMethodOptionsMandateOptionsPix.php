<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    PaymentMethodOptionsMandateOptionsPixAmountIncludesIof, PaymentMethodOptionsMandateOptionsPixAmountType,
    PaymentMethodOptionsMandateOptionsPixPaymentSchedule
};

final class PaymentMethodOptionsMandateOptionsPix extends DTO
{
    public int $amount;

    public PaymentMethodOptionsMandateOptionsPixAmountIncludesIof $amount_includes_iof;

    public PaymentMethodOptionsMandateOptionsPixAmountType $amount_type;

    public string $currency;

    #[Length(max: 5000)]
    public string $end_date;

    public PaymentMethodOptionsMandateOptionsPixPaymentSchedule $payment_schedule;

    #[Length(max: 5000)]
    public string $reference;

    #[Length(max: 5000)]
    public string $start_date;
}
