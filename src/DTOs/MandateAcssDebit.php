<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\MandateAcssDebitDefaultFor;
use \StripeSDK\Enums\{MandateAcssDebitPaymentSchedule, MandateAcssDebitTransactionType};

final class MandateAcssDebit extends DTO
{
    public MandateAcssDebitDefaultFor $default_for;

    #[Length(max: 5000), NullableField]
    public ?string $interval_description;

    #[Required]
    public MandateAcssDebitPaymentSchedule $payment_schedule;

    #[Required]
    public MandateAcssDebitTransactionType $transaction_type;
}
