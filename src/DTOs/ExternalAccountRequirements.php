<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{ExternalAccountRequirementsErrors, Strings};

final class ExternalAccountRequirements extends DTO
{
    public ?Strings $currently_due;

    public ?ExternalAccountRequirementsErrors $errors;

    public ?Strings $past_due;

    public ?Strings $pending_verification;
}
