<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\CustomerBalance\BankTransfer;
use \StripeSDK\Enums\{
    CheckoutAffirmPaymentMethodOptionsSetupFutureUsage, CheckoutCustomerBalancePaymentMethodOptionsFundingType
};

final class CustomerBalance extends DTO
{
    public BankTransfer $bank_transfer;

    public CheckoutCustomerBalancePaymentMethodOptionsFundingType $funding_type;

    public CheckoutAffirmPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
