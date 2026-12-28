<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{IssuingCardSpendingLimitArray, Strings};
use \StripeSDK\Collections\IssuingCardAuthorizationControls\{
    AllowedCardPresences, AllowedCategories, BlockedCardPresences, BlockedCategories
};

final class IssuingCardAuthorizationControls extends DTO
{
    public ?AllowedCardPresences $allowed_card_presences;

    public ?AllowedCategories $allowed_categories;

    public ?Strings $allowed_merchant_countries;

    public ?BlockedCardPresences $blocked_card_presences;

    public ?BlockedCategories $blocked_categories;

    public ?Strings $blocked_merchant_countries;

    public ?IssuingCardSpendingLimitArray $spending_limits;

    public ?string $spending_limits_currency;
}
