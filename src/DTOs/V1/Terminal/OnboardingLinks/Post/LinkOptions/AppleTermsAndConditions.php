<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\OnboardingLinks\Post\LinkOptions;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class AppleTermsAndConditions extends DTO
{
    public bool $allow_relinking;

    #[Required, Length(max: 5000)]
    public string $merchant_display_name;
}
