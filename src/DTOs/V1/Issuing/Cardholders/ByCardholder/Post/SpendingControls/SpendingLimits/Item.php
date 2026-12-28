<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Cardholders\ByCardholder\Post\SpendingControls\SpendingLimits;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\Issuing\Cardholders\ByCardholder\Post\SpendingControls\SpendingLimits\Item\Categories;
use \StripeSDK\Enums\IssuingCardSpendingLimitInterval;

final class Item extends DTO
{
    #[Required]
    public int $amount;

    public Categories $categories;

    #[Required]
    public IssuingCardSpendingLimitInterval $interval;
}
