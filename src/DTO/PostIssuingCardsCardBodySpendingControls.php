<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostIssuingCardsCardBodySpendingControlsAllowedCardPresences,
    PostIssuingCardsCardBodySpendingControlsAllowedCategories,
    PostIssuingCardsCardBodySpendingControlsBlockedCardPresences,
    PostIssuingCardsCardBodySpendingControlsBlockedCategories, PostIssuingCardsCardBodySpendingControlsSpendingLimits,
    StringMap
};

final class PostIssuingCardsCardBodySpendingControls extends DTO
{
    public PostIssuingCardsCardBodySpendingControlsAllowedCardPresences $allowed_card_presences;

    public PostIssuingCardsCardBodySpendingControlsAllowedCategories $allowed_categories;

    public StringMap $allowed_merchant_countries;

    public PostIssuingCardsCardBodySpendingControlsBlockedCardPresences $blocked_card_presences;

    public PostIssuingCardsCardBodySpendingControlsBlockedCategories $blocked_categories;

    public StringMap $blocked_merchant_countries;

    public PostIssuingCardsCardBodySpendingControlsSpendingLimits $spending_limits;
}
