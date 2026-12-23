<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{AccountRequirementsAlternatives, AccountRequirementsErrors, Strings};
use \StripeSDK\Enums\AccountRequirementsDisabledReason;

final class AccountRequirements extends DTO
{
    public ?AccountRequirementsAlternatives $alternatives;

    public ?int $current_deadline;

    public ?Strings $currently_due;

    public ?AccountRequirementsDisabledReason $disabled_reason;

    public ?AccountRequirementsErrors $errors;

    public ?Strings $eventually_due;

    public ?Strings $past_due;

    public ?Strings $pending_verification;
}
