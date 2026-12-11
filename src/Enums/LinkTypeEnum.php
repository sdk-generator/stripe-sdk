<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * The type of link being generated.
 *
 * Used by:
 * - terminal.onboarding_link.Link_type
 * - V1.Terminal.OnboardingLinks.Post.Link_type
 */
enum LinkTypeEnum: string
{
    case AppleTermsAndConditions = 'apple_terms_and_conditions';
}
