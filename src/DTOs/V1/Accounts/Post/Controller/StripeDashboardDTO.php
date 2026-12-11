<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\Post\Controller;

/**
 * controller_dashboard_specs
 */
final class StripeDashboardDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Enums\Type\StripeDashboardEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'type' => is_string($value) ? $this->type = \StripeSDK\Enums\Type\StripeDashboardEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
