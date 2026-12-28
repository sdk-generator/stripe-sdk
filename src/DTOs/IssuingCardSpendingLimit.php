<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\IssuingCardSpendingLimit\Categories;
use \StripeSDK\Enums\IssuingCardSpendingLimitInterval;

final class IssuingCardSpendingLimit extends DTO
{
    #[Required]
    public int $amount;

    public ?Categories $categories;

    #[Required]
    public IssuingCardSpendingLimitInterval $interval;
}
