<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{AccountFutureRequirementsAlternatives, AccountFutureRequirementsErrors, Strings};
use \StripeSDK\Enums\AccountFutureRequirementsDisabledReason;

final class AccountFutureRequirements extends DTO
{
    public ?AccountFutureRequirementsAlternatives $alternatives;

    public ?int $current_deadline;

    public ?Strings $currently_due;

    public ?AccountFutureRequirementsDisabledReason $disabled_reason;

    public ?AccountFutureRequirementsErrors $errors;

    public ?Strings $eventually_due;

    public ?Strings $past_due;

    public ?Strings $pending_verification;
}
