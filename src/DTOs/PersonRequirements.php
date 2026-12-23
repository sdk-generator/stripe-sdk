<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PersonRequirementsAlternatives, PersonRequirementsErrors, Strings};

final class PersonRequirements extends DTO
{
    public ?PersonRequirementsAlternatives $alternatives;

    #[Required]
    public Strings $currently_due;

    #[Required]
    public PersonRequirementsErrors $errors;

    #[Required]
    public Strings $eventually_due;

    #[Required]
    public Strings $past_due;

    #[Required]
    public Strings $pending_verification;
}
