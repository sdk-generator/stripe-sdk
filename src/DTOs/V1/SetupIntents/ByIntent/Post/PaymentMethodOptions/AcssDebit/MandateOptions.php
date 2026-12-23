<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions\AcssDebit;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostSetupIntentsIntentBodyPaymentMethodOptionsAcssDebitMandateOptionsDefaultFor;
use \StripeSDK\Enums\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions\AcssDebit\{
    MandateOptionsPaymentSchedule, MandateOptionsTransactionType
};

final class MandateOptions extends DTO
{
    public string $custom_mandate_url;

    public PostSetupIntentsIntentBodyPaymentMethodOptionsAcssDebitMandateOptionsDefaultFor $default_for;

    #[Length(max: 500)]
    public string $interval_description;

    public MandateOptionsPaymentSchedule $payment_schedule;

    public MandateOptionsTransactionType $transaction_type;
}
