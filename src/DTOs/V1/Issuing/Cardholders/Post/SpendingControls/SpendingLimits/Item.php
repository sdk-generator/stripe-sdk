<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Cardholders\Post\SpendingControls\SpendingLimits;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostIssuingCardholdersBodySpendingControlsSpendingLimitsItemCategories;
use \StripeSDK\Enums\V1\Issuing\Cardholders\Post\SpendingControls\SpendingLimits\ItemInterval;

final class Item extends DTO
{
    #[Required]
    public int $amount;

    public PostIssuingCardholdersBodySpendingControlsSpendingLimitsItemCategories $categories;

    #[Required]
    public ItemInterval $interval;
}
