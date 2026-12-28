<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\IssuingCardholderSpendingLimit\Categories;
use \StripeSDK\Enums\IssuingCardSpendingLimitInterval;

final class IssuingCardholderSpendingLimit extends DTO
{
    #[Required]
    public int $amount;

    public ?Categories $categories;

    #[Required]
    public IssuingCardSpendingLimitInterval $interval;
}
