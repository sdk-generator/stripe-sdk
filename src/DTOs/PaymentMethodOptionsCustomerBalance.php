<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    CheckoutAffirmPaymentMethodOptionsSetupFutureUsage, CheckoutCustomerBalancePaymentMethodOptionsFundingType
};

final class PaymentMethodOptionsCustomerBalance extends DTO
{
    public PaymentMethodOptionsCustomerBalanceBankTransfer $bank_transfer;

    public ?CheckoutCustomerBalancePaymentMethodOptionsFundingType $funding_type;

    public CheckoutAffirmPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
