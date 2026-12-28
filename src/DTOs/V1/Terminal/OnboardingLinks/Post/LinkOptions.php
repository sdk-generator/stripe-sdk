<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\OnboardingLinks\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Terminal\OnboardingLinks\Post\LinkOptions\AppleTermsAndConditions;

final class LinkOptions extends DTO
{
    public AppleTermsAndConditions $apple_terms_and_conditions;
}
