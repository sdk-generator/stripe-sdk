<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Payto\Option1;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Payto\Option1\{
    MandateOptionsAmountType, MandateOptionsPaymentSchedule, MandateOptionsPurpose
};

final class MandateOptions extends DTO
{
    public int|string $amount;

    public MandateOptionsAmountType $amount_type;

    public string $end_date;

    public MandateOptionsPaymentSchedule $payment_schedule;

    public int|string $payments_per_period;

    public MandateOptionsPurpose $purpose;
}
