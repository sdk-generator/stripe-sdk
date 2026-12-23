<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\CustomerBalance;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\CustomerBalance\Option1\BankTransfer;
use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\CustomerBalance\{
    Option1FundingType, Option1SetupFutureUsage
};

final class Option1 extends DTO
{
    public BankTransfer $bank_transfer;

    public Option1FundingType $funding_type;

    public Option1SetupFutureUsage $setup_future_usage;
}
