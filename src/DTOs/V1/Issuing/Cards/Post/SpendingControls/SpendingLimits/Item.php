<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Cards\Post\SpendingControls\SpendingLimits;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostIssuingCardsBodySpendingControlsSpendingLimitsItemCategories;
use \StripeSDK\Enums\V1\Issuing\Cards\Post\SpendingControls\SpendingLimits\ItemInterval;

final class Item extends DTO
{
    #[Required]
    public int $amount;

    public PostIssuingCardsBodySpendingControlsSpendingLimitsItemCategories $categories;

    #[Required]
    public ItemInterval $interval;
}
