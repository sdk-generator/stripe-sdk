<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{AccountRequirementsErrorArray, Strings};

final class ExternalAccountRequirements extends DTO
{
    public ?Strings $currently_due;

    public ?AccountRequirementsErrorArray $errors;

    public ?Strings $past_due;

    public ?Strings $pending_verification;
}
