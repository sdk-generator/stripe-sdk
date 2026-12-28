<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Terminal;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\TerminalOnboardingLinkLinkOptions;

final class OnboardingLink extends DTO
{
    #[Required]
    public TerminalOnboardingLinkLinkOptions $link_options;

    #[Wire('link_type')]
    public const string LINK_TYPE = 'apple_terms_and_conditions';

    #[Wire('object')]
    public const string OBJECT = 'terminal.onboarding_link';

    #[Length(max: 5000), NullableField]
    public ?string $on_behalf_of;

    #[Required, Length(max: 5000)]
    public string $redirect_url;
}
