<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ProductCatalog\TrialOffers\Post;

/**
 * trial_offer_end_behavior_param
 *
 * Define behavior that occurs at the end of the trial.
 */
final class EndBehaviorDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'transition',
    ];

    public \StripeSDK\DTOs\V1\ProductCatalog\TrialOffers\Post\EndBehavior\BehaviorTransitionDTO $transition;
}
