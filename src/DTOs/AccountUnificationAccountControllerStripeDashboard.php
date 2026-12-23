<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type4;

final class AccountUnificationAccountControllerStripeDashboard extends DTO
{
    #[Required]
    public Type4 $type;
}
