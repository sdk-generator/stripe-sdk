<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    CheckoutCustomerBalancePaymentMethodOptionsFundingType, CheckoutCustomerBalancePaymentMethodOptionsSetupFutureUsage
};

final class CheckoutCustomerBalancePaymentMethodOptions extends DTO
{
    public CheckoutCustomerBalanceBankTransferPaymentMethodOptions $bank_transfer;

    public ?CheckoutCustomerBalancePaymentMethodOptionsFundingType $funding_type;

    public CheckoutCustomerBalancePaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
