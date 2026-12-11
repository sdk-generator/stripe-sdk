<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\AccountLinks\Post;

/**
 * collection_options_params
 *
 * Specifies the requirements that Stripe collects from connected accounts in the Connect Onboarding flow.
 */
final class CollectionOptionsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Enums\CollectEnum $fields;
    public \StripeSDK\Enums\FutureRequirementsEnum $future_requirements;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'fields' => is_string($value) ? $this->fields = \StripeSDK\Enums\CollectEnum::from($value) : parent::assignMember($name, $value),
            'future_requirements' => is_string($value) ? $this->future_requirements = \StripeSDK\Enums\FutureRequirementsEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
