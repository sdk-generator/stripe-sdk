<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\RequirementCollection;

final class PostAccountsBodyControllerLosses extends DTO
{
    public RequirementCollection $payments;
}
