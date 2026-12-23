<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{PaymentSchedule, TransactionType};

final class PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsAcssDebitOption1MandateOptions extends DTO
{
    public string $custom_mandate_url;

    #[Length(max: 500)]
    public string $interval_description;

    public PaymentSchedule $payment_schedule;

    public TransactionType $transaction_type;
}
