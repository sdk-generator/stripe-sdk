<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\AccountUnificationAccountControllerStripeDashboardType;

final class AccountUnificationAccountControllerStripeDashboard extends DTO
{
    #[Required]
    public AccountUnificationAccountControllerStripeDashboardType $type;
}
