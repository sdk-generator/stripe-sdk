<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\Post\Controller;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Accounts\Post\Controller\StripeDashboardType;

final class StripeDashboard extends DTO
{
    public StripeDashboardType $type;
}
