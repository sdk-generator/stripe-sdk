<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{AccountRequirementsAlternativeArray, AccountRequirementsErrorArray, Strings};

final class PersonFutureRequirements extends DTO
{
    public ?AccountRequirementsAlternativeArray $alternatives;

    #[Required]
    public Strings $currently_due;

    #[Required]
    public AccountRequirementsErrorArray $errors;

    #[Required]
    public Strings $eventually_due;

    #[Required]
    public Strings $past_due;

    #[Required]
    public Strings $pending_verification;
}
