<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{AccountRequirementsAlternativeArray, AccountRequirementsErrorArray, Strings};
use \StripeSDK\Enums\AccountFutureRequirementsDisabledReason;

final class AccountFutureRequirements extends DTO
{
    public ?AccountRequirementsAlternativeArray $alternatives;

    public ?int $current_deadline;

    public ?Strings $currently_due;

    public ?AccountFutureRequirementsDisabledReason $disabled_reason;

    public ?AccountRequirementsErrorArray $errors;

    public ?Strings $eventually_due;

    public ?Strings $past_due;

    public ?Strings $pending_verification;
}
