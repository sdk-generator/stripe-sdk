<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Billing\CreditGrants\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Billing\CreditGrants\Post\ApplicabilityConfig\Scope;

final class ApplicabilityConfig extends DTO
{
    #[Required]
    public Scope $scope;
}
