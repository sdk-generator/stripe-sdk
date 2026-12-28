<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\OnboardingLinks;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Terminal\OnboardingLinks\Post\LinkOptions;

final class Post extends DTO
{
    public StringMap $expand;

    #[Required]
    public LinkOptions $link_options;

    #[Wire('link_type')]
    public const string LINK_TYPE = 'apple_terms_and_conditions';

    #[Length(max: 5000)]
    public string $on_behalf_of;
}
