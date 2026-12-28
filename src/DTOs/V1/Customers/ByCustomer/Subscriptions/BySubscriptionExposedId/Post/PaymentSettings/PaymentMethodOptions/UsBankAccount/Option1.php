<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\UsBankAccount;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Customers\ByCustomer\Subscriptions\BySubscriptionExposedId\Post\PaymentSettings\PaymentMethodOptions\UsBankAccount\Option1\FinancialConnections;
use \StripeSDK\Enums\CheckoutAcssDebitPaymentMethodOptionsVerificationMethod;

final class Option1 extends DTO
{
    public FinancialConnections $financial_connections;

    public CheckoutAcssDebitPaymentMethodOptionsVerificationMethod $verification_method;
}
