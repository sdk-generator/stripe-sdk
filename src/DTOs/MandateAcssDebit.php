<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\MandateAcssDebit\DefaultFor;
use \StripeSDK\Enums\{CheckoutAcssDebitMandateOptionsPaymentSchedule, CheckoutAcssDebitMandateOptionsTransactionType};

final class MandateAcssDebit extends DTO
{
    public DefaultFor $default_for;

    #[Length(max: 5000), NullableField]
    public ?string $interval_description;

    #[Required]
    public CheckoutAcssDebitMandateOptionsPaymentSchedule $payment_schedule;

    #[Required]
    public CheckoutAcssDebitMandateOptionsTransactionType $transaction_type;
}
