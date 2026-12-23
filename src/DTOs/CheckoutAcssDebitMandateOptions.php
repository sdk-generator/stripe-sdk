<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\CheckoutAcssDebitMandateOptionsDefaultFor;
use \StripeSDK\Enums\{CheckoutAcssDebitMandateOptionsPaymentSchedule, CheckoutAcssDebitMandateOptionsTransactionType};

final class CheckoutAcssDebitMandateOptions extends DTO
{
    #[Length(max: 5000)]
    public string $custom_mandate_url;

    public CheckoutAcssDebitMandateOptionsDefaultFor $default_for;

    #[Length(max: 5000), NullableField]
    public ?string $interval_description;

    public ?CheckoutAcssDebitMandateOptionsPaymentSchedule $payment_schedule;

    public ?CheckoutAcssDebitMandateOptionsTransactionType $transaction_type;
}
