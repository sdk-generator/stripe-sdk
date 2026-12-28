<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\Upi\MandateOptions;

final class Upi extends DTO
{
    public MandateOptions $mandate_options;
}
