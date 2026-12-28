<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\AcssDebit\Option1;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{CheckoutAcssDebitMandateOptionsPaymentSchedule, CheckoutAcssDebitMandateOptionsTransactionType};

final class MandateOptions extends DTO
{
    public string $custom_mandate_url;

    #[Length(max: 500)]
    public string $interval_description;

    public CheckoutAcssDebitMandateOptionsPaymentSchedule $payment_schedule;

    public CheckoutAcssDebitMandateOptionsTransactionType $transaction_type;
}
