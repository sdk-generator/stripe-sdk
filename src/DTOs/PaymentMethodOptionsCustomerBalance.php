<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    PaymentMethodOptionsCustomerBalanceFundingType, PaymentMethodOptionsCustomerBalanceSetupFutureUsage
};

final class PaymentMethodOptionsCustomerBalance extends DTO
{
    public PaymentMethodOptionsCustomerBalanceBankTransfer $bank_transfer;

    public ?PaymentMethodOptionsCustomerBalanceFundingType $funding_type;

    public PaymentMethodOptionsCustomerBalanceSetupFutureUsage $setup_future_usage;
}
