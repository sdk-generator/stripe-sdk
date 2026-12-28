<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\Strings;

final class AccountRequirementsAlternative extends DTO
{
    #[Required]
    public Strings $alternative_fields_due;

    #[Required]
    public Strings $original_fields_due;
}
