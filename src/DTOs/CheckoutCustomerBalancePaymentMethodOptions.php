<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    CheckoutAffirmPaymentMethodOptionsSetupFutureUsage, CheckoutCustomerBalancePaymentMethodOptionsFundingType
};

final class CheckoutCustomerBalancePaymentMethodOptions extends DTO
{
    public CheckoutCustomerBalanceBankTransferPaymentMethodOptions $bank_transfer;

    public ?CheckoutCustomerBalancePaymentMethodOptionsFundingType $funding_type;

    public CheckoutAffirmPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
