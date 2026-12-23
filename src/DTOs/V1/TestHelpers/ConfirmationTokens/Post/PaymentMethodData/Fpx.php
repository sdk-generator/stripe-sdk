<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\FpxBank;

final class Fpx extends DTO
{
    #[Required, Length(max: 5000)]
    public FpxBank $bank;
}
