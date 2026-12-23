<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\CustomerBalance;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\CustomerBalance\Option1\BankTransfer;
use \StripeSDK\Enums\{FundingType, SetupFutureUsage2};

final class Option1 extends DTO
{
    public BankTransfer $bank_transfer;

    public FundingType $funding_type;

    public SetupFutureUsage2 $setup_future_usage;
}
