<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PersonFutureRequirementsAlternatives, PersonFutureRequirementsErrors, Strings};

final class PersonFutureRequirements extends DTO
{
    public ?PersonFutureRequirementsAlternatives $alternatives;

    #[Required]
    public Strings $currently_due;

    #[Required]
    public PersonFutureRequirementsErrors $errors;

    #[Required]
    public Strings $eventually_due;

    #[Required]
    public Strings $past_due;

    #[Required]
    public Strings $pending_verification;
}
