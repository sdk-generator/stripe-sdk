<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    CheckoutUsBankAccountPaymentMethodOptionsSetupFutureUsage,
    CheckoutUsBankAccountPaymentMethodOptionsVerificationMethod
};

final class CheckoutUsBankAccountPaymentMethodOptions extends DTO
{
    public CheckoutFinancialConnectionsPaymentMethodOptions $financial_connections;

    public CheckoutUsBankAccountPaymentMethodOptionsSetupFutureUsage $setup_future_usage;

    #[Length(max: 5000)]
    public string $target_date;

    public CheckoutUsBankAccountPaymentMethodOptionsVerificationMethod $verification_method;
}
