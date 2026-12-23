<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class TerminalOnboardingLinkLinkOptions extends DTO
{
    public ?TerminalOnboardingLinkAppleTermsAndConditions $apple_terms_and_conditions;
}
