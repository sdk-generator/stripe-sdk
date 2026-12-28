<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    CheckoutAcssDebitPaymentMethodOptionsSetupFutureUsage, CheckoutAcssDebitPaymentMethodOptionsVerificationMethod,
    PaymentIntentPaymentMethodOptionsUsBankAccountTransactionPurpose
};

final class PaymentIntentPaymentMethodOptionsUsBankAccount extends DTO
{
    public LinkedAccountOptionsCommon $financial_connections;

    public PaymentMethodOptionsUsBankAccountMandateOptions $mandate_options;

    public CheckoutAcssDebitPaymentMethodOptionsSetupFutureUsage $setup_future_usage;

    #[Length(max: 5000)]
    public string $target_date;

    public PaymentIntentPaymentMethodOptionsUsBankAccountTransactionPurpose $transaction_purpose;

    public CheckoutAcssDebitPaymentMethodOptionsVerificationMethod $verification_method;
}
