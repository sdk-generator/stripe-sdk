<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\IssuingCardholderRequirementsPastDue;
use \StripeSDK\Enums\DisabledReason4;

final class IssuingCardholderRequirements extends DTO
{
    public ?DisabledReason4 $disabled_reason;

    public ?IssuingCardholderRequirementsPastDue $past_due;
}
