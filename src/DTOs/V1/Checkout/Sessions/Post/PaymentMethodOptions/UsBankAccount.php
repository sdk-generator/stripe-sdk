<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\UsBankAccount\FinancialConnections;
use \StripeSDK\Enums\{
    CheckoutAcssDebitPaymentMethodOptionsSetupFutureUsage, CheckoutUsBankAccountPaymentMethodOptionsVerificationMethod
};

final class UsBankAccount extends DTO
{
    public FinancialConnections $financial_connections;

    public CheckoutAcssDebitPaymentMethodOptionsSetupFutureUsage $setup_future_usage;

    #[Length(max: 5000)]
    public string $target_date;

    public CheckoutUsBankAccountPaymentMethodOptionsVerificationMethod $verification_method;
}
