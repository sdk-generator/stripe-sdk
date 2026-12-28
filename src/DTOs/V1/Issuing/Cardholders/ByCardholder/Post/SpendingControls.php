<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Cardholders\ByCardholder\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Collections\V1\Issuing\Cardholders\ByCardholder\Post\SpendingControls\{
    AllowedCardPresences, AllowedCategories, BlockedCardPresences, BlockedCategories, SpendingLimits
};

final class SpendingControls extends DTO
{
    public AllowedCardPresences $allowed_card_presences;

    public AllowedCategories $allowed_categories;

    public StringMap $allowed_merchant_countries;

    public BlockedCardPresences $blocked_card_presences;

    public BlockedCategories $blocked_categories;

    public StringMap $blocked_merchant_countries;

    public SpendingLimits $spending_limits;

    public string $spending_limits_currency;
}
