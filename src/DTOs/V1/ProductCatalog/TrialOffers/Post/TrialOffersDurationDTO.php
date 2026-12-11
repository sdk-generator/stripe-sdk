<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ProductCatalog\TrialOffers\Post;

/**
 * trial_offer_duration_param
 *
 * Duration of one service period of the trial.
 */
final class TrialOffersDurationDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public \StripeSDK\DTOs\V1\ProductCatalog\TrialOffers\Post\Duration\DurationRelativeDTO $relative;
    public \StripeSDK\Enums\Type\OfferDurationEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'type' => is_string($value) ? $this->type = \StripeSDK\Enums\Type\OfferDurationEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
