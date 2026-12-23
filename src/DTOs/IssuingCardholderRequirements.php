<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\IssuingCardholderRequirementsPastDue;
use \StripeSDK\Enums\IssuingCardholderRequirementsDisabledReason;

final class IssuingCardholderRequirements extends DTO
{
    public ?IssuingCardholderRequirementsDisabledReason $disabled_reason;

    public ?IssuingCardholderRequirementsPastDue $past_due;
}
