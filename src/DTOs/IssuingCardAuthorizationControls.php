<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    IssuingCardAuthorizationControlsAllowedCardPresences, IssuingCardAuthorizationControlsAllowedCategories,
    IssuingCardAuthorizationControlsBlockedCardPresences, IssuingCardAuthorizationControlsBlockedCategories,
    IssuingCardAuthorizationControlsSpendingLimits, Strings
};

final class IssuingCardAuthorizationControls extends DTO
{
    public ?IssuingCardAuthorizationControlsAllowedCardPresences $allowed_card_presences;

    public ?IssuingCardAuthorizationControlsAllowedCategories $allowed_categories;

    public ?Strings $allowed_merchant_countries;

    public ?IssuingCardAuthorizationControlsBlockedCardPresences $blocked_card_presences;

    public ?IssuingCardAuthorizationControlsBlockedCategories $blocked_categories;

    public ?Strings $blocked_merchant_countries;

    public ?IssuingCardAuthorizationControlsSpendingLimits $spending_limits;

    public ?string $spending_limits_currency;
}
