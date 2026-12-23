<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{FundingType, SetupFutureUsage2};

final class PostPaymentIntentsBodyPaymentMethodOptionsCustomerBalanceOption1 extends DTO
{
    public PostPaymentIntentsBodyPaymentMethodOptionsCustomerBalanceOption1BankTransfer $bank_transfer;

    public FundingType $funding_type;

    public SetupFutureUsage2 $setup_future_usage;
}
