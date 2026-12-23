<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostIssuingCardsBodySpendingControlsAllowedCardPresences, PostIssuingCardsBodySpendingControlsAllowedCategories,
    PostIssuingCardsBodySpendingControlsBlockedCardPresences, PostIssuingCardsBodySpendingControlsBlockedCategories,
    PostIssuingCardsBodySpendingControlsSpendingLimits, StringMap
};

final class PostIssuingCardsBodySpendingControls extends DTO
{
    public PostIssuingCardsBodySpendingControlsAllowedCardPresences $allowed_card_presences;

    public PostIssuingCardsBodySpendingControlsAllowedCategories $allowed_categories;

    public StringMap $allowed_merchant_countries;

    public PostIssuingCardsBodySpendingControlsBlockedCardPresences $blocked_card_presences;

    public PostIssuingCardsBodySpendingControlsBlockedCategories $blocked_categories;

    public StringMap $blocked_merchant_countries;

    public PostIssuingCardsBodySpendingControlsSpendingLimits $spending_limits;
}
