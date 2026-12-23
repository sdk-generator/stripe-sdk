<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\RequirementCollection;

final class AccountUnificationAccountControllerLosses extends DTO
{
    #[Required]
    public RequirementCollection $payments;
}
