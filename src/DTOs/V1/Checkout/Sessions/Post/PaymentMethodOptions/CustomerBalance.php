<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\CustomerBalance\BankTransfer;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\{
    CustomerBalanceFundingType, CustomerBalanceSetupFutureUsage
};

final class CustomerBalance extends DTO
{
    public BankTransfer $bank_transfer;

    public CustomerBalanceFundingType $funding_type;

    public CustomerBalanceSetupFutureUsage $setup_future_usage;
}
