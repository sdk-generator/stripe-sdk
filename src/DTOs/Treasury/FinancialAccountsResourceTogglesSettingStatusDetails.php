<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Treasury;

/**
 * StatusDetailsResource
 *
 * Additional details on the FinancialAccount Features information.
 */
final class FinancialAccountsResourceTogglesSettingStatusDetails extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'code',
    ];

    /**
     * Represents the reason why the status is `pending` or `restricted`.
     */
    public \StripeSDK\Enums\Code\StatusDetailsEnum $code;
    /**
     * Represents what the user should do, if anything, to activate the Feature.
     */
    public ?\StripeSDK\Enums\Resolution\StatusDetailsEnum $resolution;
    /**
     * The `platform_restrictions` that are restricting this Feature.
     */
    public \StripeSDK\Enums\RestrictionEnum $restriction;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'code' => is_string($value) ? $this->code = \StripeSDK\Enums\Code\StatusDetailsEnum::from($value) : parent::assignMember($name, $value),
            'resolution' => $value === null || is_string($value) ? $this->resolution = $value === null ? null : \StripeSDK\Enums\Resolution\StatusDetailsEnum::from($value) : parent::assignMember($name, $value),
            'restriction' => is_string($value) ? $this->restriction = \StripeSDK\Enums\RestrictionEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
