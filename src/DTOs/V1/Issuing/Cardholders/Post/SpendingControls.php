<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Cardholders\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostIssuingCardholdersBodySpendingControlsAllowedCardPresences,
    PostIssuingCardholdersBodySpendingControlsAllowedCategories,
    PostIssuingCardholdersBodySpendingControlsBlockedCardPresences,
    PostIssuingCardholdersBodySpendingControlsBlockedCategories,
    PostIssuingCardholdersBodySpendingControlsSpendingLimits, StringMap
};

final class SpendingControls extends DTO
{
    public PostIssuingCardholdersBodySpendingControlsAllowedCardPresences $allowed_card_presences;

    public PostIssuingCardholdersBodySpendingControlsAllowedCategories $allowed_categories;

    public StringMap $allowed_merchant_countries;

    public PostIssuingCardholdersBodySpendingControlsBlockedCardPresences $blocked_card_presences;

    public PostIssuingCardholdersBodySpendingControlsBlockedCategories $blocked_categories;

    public StringMap $blocked_merchant_countries;

    public PostIssuingCardholdersBodySpendingControlsSpendingLimits $spending_limits;

    public string $spending_limits_currency;
}
