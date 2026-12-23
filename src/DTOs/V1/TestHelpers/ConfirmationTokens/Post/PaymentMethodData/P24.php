<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\P24Bank;

final class P24 extends DTO
{
    public P24Bank $bank;
}
