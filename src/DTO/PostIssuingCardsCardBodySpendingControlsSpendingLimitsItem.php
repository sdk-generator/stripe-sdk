<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostIssuingCardsCardBodySpendingControlsSpendingLimitsItemCategories;
use \StripeSDK\Enums\Interval2;

final class PostIssuingCardsCardBodySpendingControlsSpendingLimitsItem extends DTO
{
    #[Required]
    public int $amount;

    public PostIssuingCardsCardBodySpendingControlsSpendingLimitsItemCategories $categories;

    #[Required]
    public Interval2 $interval;
}
