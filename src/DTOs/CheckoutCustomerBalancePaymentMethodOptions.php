<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{FundingType, SetupFutureUsage2};

final class CheckoutCustomerBalancePaymentMethodOptions extends DTO
{
    public CheckoutCustomerBalanceBankTransferPaymentMethodOptions $bank_transfer;

    public ?FundingType $funding_type;

    public SetupFutureUsage2 $setup_future_usage;
}
