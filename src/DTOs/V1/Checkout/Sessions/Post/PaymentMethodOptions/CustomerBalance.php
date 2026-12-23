<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\CustomerBalance\BankTransfer;
use \StripeSDK\Enums\{FundingType, SetupFutureUsage2};

final class CustomerBalance extends DTO
{
    public BankTransfer $bank_transfer;

    public FundingType $funding_type;

    public SetupFutureUsage2 $setup_future_usage;
}
