<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\UsBankAccount;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\UsBankAccount\Option1\{
    FinancialConnections, MandateOptions, Networks
};
use \StripeSDK\Enums\CheckoutAcssDebitPaymentMethodOptionsVerificationMethod;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\UpiSetupFutureUsage;
use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\UsBankAccount\Option1TransactionPurpose;

final class Option1 extends DTO
{
    public FinancialConnections $financial_connections;

    public MandateOptions $mandate_options;

    public Networks $networks;

    public UpiSetupFutureUsage $setup_future_usage;

    #[Length(max: 5000)]
    public string $target_date;

    public Option1TransactionPurpose $transaction_purpose;

    public CheckoutAcssDebitPaymentMethodOptionsVerificationMethod $verification_method;
}
