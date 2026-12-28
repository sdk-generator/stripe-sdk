<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\AcssDebit;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\SetupIntents\ByIntent\Confirm\Post\PaymentMethodOptions\AcssDebit\MandateOptions\DefaultFor;
use \StripeSDK\Enums\{CheckoutAcssDebitMandateOptionsPaymentSchedule, CheckoutAcssDebitMandateOptionsTransactionType};

final class MandateOptions extends DTO
{
    public string $custom_mandate_url;

    public DefaultFor $default_for;

    #[Length(max: 500)]
    public string $interval_description;

    public CheckoutAcssDebitMandateOptionsPaymentSchedule $payment_schedule;

    public CheckoutAcssDebitMandateOptionsTransactionType $transaction_type;
}
