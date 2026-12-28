<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\TestHelpers\ConfirmationTokens\Post\PaymentMethodData\SofortCountry;

final class Sofort extends DTO
{
    #[Required]
    public SofortCountry $country;
}
