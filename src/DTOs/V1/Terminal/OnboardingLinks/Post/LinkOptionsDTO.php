<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\OnboardingLinks\Post;

/**
 * link_options_params
 *
 * Specific fields needed to generate the desired link type.
 */
final class LinkOptionsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Terminal\OnboardingLinks\Post\LinkOptions\AndConditionsDTO $apple_terms_and_conditions;
}
