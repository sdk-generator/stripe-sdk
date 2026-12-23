<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\IssuingCardholderSpendingLimitCategories;
use \StripeSDK\Enums\IssuingCardholderSpendingLimitInterval;

final class IssuingCardholderSpendingLimit extends DTO
{
    #[Required]
    public int $amount;

    public ?IssuingCardholderSpendingLimitCategories $categories;

    #[Required]
    public IssuingCardholderSpendingLimitInterval $interval;
}
