<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Billing\CreditGrants\Post;

/**
 * amount_param
 *
 * Amount of this credit grant.
 */
final class CreditGrantsAmountDTO extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    public \StripeSDK\DTOs\V1\Billing\CreditGrants\Post\Amount\AmountMonetaryDTO $monetary;
    public \StripeSDK\Enums\Type\ResourceAmountEnum $type;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'type' => is_string($value) ? $this->type = \StripeSDK\Enums\Type\ResourceAmountEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
