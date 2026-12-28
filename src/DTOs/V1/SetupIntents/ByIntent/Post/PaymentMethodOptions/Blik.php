<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions\Blik\MandateOptions;

final class Blik extends DTO
{
    #[Length(max: 5000)]
    public string $code;

    public MandateOptions $mandate_options;
}
