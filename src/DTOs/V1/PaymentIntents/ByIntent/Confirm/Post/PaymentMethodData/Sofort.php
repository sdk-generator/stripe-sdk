<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodData;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\PaymentMethods\Post\SofortCountry;

final class Sofort extends DTO
{
    #[Required]
    public SofortCountry $country;
}
