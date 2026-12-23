<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Cardholders\ByCardholder\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostIssuingCardholdersCardholderBodySpendingControlsAllowedCardPresences,
    PostIssuingCardholdersCardholderBodySpendingControlsAllowedCategories,
    PostIssuingCardholdersCardholderBodySpendingControlsBlockedCardPresences,
    PostIssuingCardholdersCardholderBodySpendingControlsBlockedCategories,
    PostIssuingCardholdersCardholderBodySpendingControlsSpendingLimits, StringMap
};

final class SpendingControls extends DTO
{
    public PostIssuingCardholdersCardholderBodySpendingControlsAllowedCardPresences $allowed_card_presences;

    public PostIssuingCardholdersCardholderBodySpendingControlsAllowedCategories $allowed_categories;

    public StringMap $allowed_merchant_countries;

    public PostIssuingCardholdersCardholderBodySpendingControlsBlockedCardPresences $blocked_card_presences;

    public PostIssuingCardholdersCardholderBodySpendingControlsBlockedCategories $blocked_categories;

    public StringMap $blocked_merchant_countries;

    public PostIssuingCardholdersCardholderBodySpendingControlsSpendingLimits $spending_limits;

    public string $spending_limits_currency;
}
