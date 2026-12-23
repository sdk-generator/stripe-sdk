<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostIssuingCardholdersCardholderBodySpendingControlsSpendingLimitsItemCategories;
use \StripeSDK\Enums\Interval2;

final class PostIssuingCardholdersCardholderBodySpendingControlsSpendingLimitsItem extends DTO
{
    #[Required]
    public int $amount;

    public PostIssuingCardholdersCardholderBodySpendingControlsSpendingLimitsItemCategories $categories;

    #[Required]
    public Interval2 $interval;
}
