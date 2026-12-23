<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    AccountCapabilityFutureRequirementsAlternatives, AccountCapabilityFutureRequirementsErrors, Strings
};
use \StripeSDK\Enums\AccountCapabilityFutureRequirementsDisabledReason;

final class AccountCapabilityFutureRequirements extends DTO
{
    public ?AccountCapabilityFutureRequirementsAlternatives $alternatives;

    public ?int $current_deadline;

    #[Required]
    public Strings $currently_due;

    public ?AccountCapabilityFutureRequirementsDisabledReason $disabled_reason;

    #[Required]
    public AccountCapabilityFutureRequirementsErrors $errors;

    #[Required]
    public Strings $eventually_due;

    #[Required]
    public Strings $past_due;

    #[Required]
    public Strings $pending_verification;
}
