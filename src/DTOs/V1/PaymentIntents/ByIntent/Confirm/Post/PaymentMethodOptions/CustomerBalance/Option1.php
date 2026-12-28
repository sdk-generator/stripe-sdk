<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\CustomerBalance;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\CustomerBalance\Option1\BankTransfer;
use \StripeSDK\Enums\{
    CheckoutAffirmPaymentMethodOptionsSetupFutureUsage, CheckoutCustomerBalancePaymentMethodOptionsFundingType
};

final class Option1 extends DTO
{
    public BankTransfer $bank_transfer;

    public CheckoutCustomerBalancePaymentMethodOptionsFundingType $funding_type;

    public CheckoutAffirmPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
