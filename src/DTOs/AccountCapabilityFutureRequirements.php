<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{AccountRequirementsAlternativeArray, AccountRequirementsErrorArray, Strings};
use \StripeSDK\Enums\AccountCapabilityFutureRequirementsDisabledReason;

final class AccountCapabilityFutureRequirements extends DTO
{
    public ?AccountRequirementsAlternativeArray $alternatives;

    public ?int $current_deadline;

    #[Required]
    public Strings $currently_due;

    public ?AccountCapabilityFutureRequirementsDisabledReason $disabled_reason;

    #[Required]
    public AccountRequirementsErrorArray $errors;

    #[Required]
    public Strings $eventually_due;

    #[Required]
    public Strings $past_due;

    #[Required]
    public Strings $pending_verification;
}
