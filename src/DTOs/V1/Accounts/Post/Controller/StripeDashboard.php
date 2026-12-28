<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\Post\Controller;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\AccountUnificationAccountControllerStripeDashboardType;

final class StripeDashboard extends DTO
{
    public AccountUnificationAccountControllerStripeDashboardType $type;
}
