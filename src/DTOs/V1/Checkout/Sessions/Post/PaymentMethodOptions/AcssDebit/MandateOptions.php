<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\AcssDebit;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostCheckoutSessionsBodyPaymentMethodOptionsAcssDebitMandateOptionsDefaultFor;
use \StripeSDK\Enums\{PaymentSchedule, TransactionType};

final class MandateOptions extends DTO
{
    public string $custom_mandate_url;

    public PostCheckoutSessionsBodyPaymentMethodOptionsAcssDebitMandateOptionsDefaultFor $default_for;

    #[Length(max: 500)]
    public string $interval_description;

    public PaymentSchedule $payment_schedule;

    public TransactionType $transaction_type;
}
