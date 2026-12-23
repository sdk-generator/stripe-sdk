<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Payto;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{AmountType2, PaymentSchedule4, Purpose4};

final class MandateOptions extends DTO
{
    public int|string $amount;

    public AmountType2 $amount_type;

    public string $end_date;

    public PaymentSchedule4 $payment_schedule;

    public int|string $payments_per_period;

    public Purpose4 $purpose;

    public string $start_date;
}
