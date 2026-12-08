<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\Post;

/**
 * controller_specs
 *
 * A hash of configuration describing the account controller's attributes.
 */
final class AccountsControllerDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Accounts\Post\Controller\ControllerFeesDTO $fees;
    public \StripeSDK\DTOs\V1\Accounts\Post\Controller\ControllerLossesDTO $losses;
    public \StripeSDK\Enums\V1\Accounts\Post\Controller\RequirementCollectionEnum $requirement_collection;
    public \StripeSDK\DTOs\V1\Accounts\Post\Controller\StripeDashboardDTO $stripe_dashboard;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'requirement_collection' => is_string($value) ? $this->requirement_collection = \StripeSDK\Enums\V1\Accounts\Post\Controller\RequirementCollectionEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
