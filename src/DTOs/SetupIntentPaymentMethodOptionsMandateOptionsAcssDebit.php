<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\SetupIntentPaymentMethodOptionsMandateOptionsAcssDebitDefaultFor;
use \StripeSDK\Enums\{PaymentSchedule, TransactionType};

final class SetupIntentPaymentMethodOptionsMandateOptionsAcssDebit extends DTO
{
    #[Length(max: 5000)]
    public string $custom_mandate_url;

    public SetupIntentPaymentMethodOptionsMandateOptionsAcssDebitDefaultFor $default_for;

    #[Length(max: 5000), NullableField]
    public ?string $interval_description;

    public ?PaymentSchedule $payment_schedule;

    public ?TransactionType $transaction_type;
}
