<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{AccountCapabilityRequirementsAlternatives, AccountCapabilityRequirementsErrors, Strings};
use \StripeSDK\Enums\AccountCapabilityRequirementsDisabledReason;

final class AccountCapabilityRequirements extends DTO
{
    public ?AccountCapabilityRequirementsAlternatives $alternatives;

    public ?int $current_deadline;

    #[Required]
    public Strings $currently_due;

    public ?AccountCapabilityRequirementsDisabledReason $disabled_reason;

    #[Required]
    public AccountCapabilityRequirementsErrors $errors;

    #[Required]
    public Strings $eventually_due;

    #[Required]
    public Strings $past_due;

    #[Required]
    public Strings $pending_verification;
}
