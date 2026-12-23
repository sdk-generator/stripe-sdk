<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    IssuingCardholderAuthorizationControlsAllowedCardPresences, IssuingCardholderAuthorizationControlsAllowedCategories,
    IssuingCardholderAuthorizationControlsBlockedCardPresences, IssuingCardholderAuthorizationControlsBlockedCategories,
    IssuingCardholderAuthorizationControlsSpendingLimits, Strings
};

final class IssuingCardholderAuthorizationControls extends DTO
{
    public ?IssuingCardholderAuthorizationControlsAllowedCardPresences $allowed_card_presences;

    public ?IssuingCardholderAuthorizationControlsAllowedCategories $allowed_categories;

    public ?Strings $allowed_merchant_countries;

    public ?IssuingCardholderAuthorizationControlsBlockedCardPresences $blocked_card_presences;

    public ?IssuingCardholderAuthorizationControlsBlockedCategories $blocked_categories;

    public ?Strings $blocked_merchant_countries;

    public ?IssuingCardholderAuthorizationControlsSpendingLimits $spending_limits;

    public ?string $spending_limits_currency;
}
