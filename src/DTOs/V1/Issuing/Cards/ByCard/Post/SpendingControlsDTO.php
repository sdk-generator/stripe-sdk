<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Cards\ByCard\Post;

/**
 * authorization_controls_param
 *
 * Rules that control spending for this card. Refer to our [documentation](https://docs.stripe.com/issuing/controls/spending-controls) for more details.
 */
final class SpendingControlsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Collections\CardPresenceEnumArray $allowed_card_presences;
    public \StripeSDK\Collections\AllowedCategoriesEnumArray $allowed_categories;
    public \StripeSDK\Collections\StringMaxLength5000Array $allowed_merchant_countries;
    public \StripeSDK\Collections\CardPresenceEnumArray $blocked_card_presences;
    public \StripeSDK\Collections\AllowedCategoriesEnumArray $blocked_categories;
    public \StripeSDK\Collections\StringMaxLength5000Array $blocked_merchant_countries;
    public \StripeSDK\Collections\V1\Issuing\Cards\ByCard\Post\SpendingControls\SpendingLimitsArray $spending_limits;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'allowed_merchant_countries' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->allowed_merchant_countries = $list : parent::assignMember($name, $value),
            'blocked_merchant_countries' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \StripeSDK\Collections\StringMaxLength5000Array::class, 'string')) !== null ? $this->blocked_merchant_countries = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
