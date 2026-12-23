<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostTerminalOnboardingLinksBody extends DTO
{
    public StringMap $expand;

    #[Required]
    public PostTerminalOnboardingLinksBodyLinkOptions $link_options;

    #[Wire('link_type')]
    public const string LINK_TYPE = 'apple_terms_and_conditions';

    #[Length(max: 5000)]
    public string $on_behalf_of;
}
