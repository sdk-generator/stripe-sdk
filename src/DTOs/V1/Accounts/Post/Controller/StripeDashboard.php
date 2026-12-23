<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\Post\Controller;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type4;

final class StripeDashboard extends DTO
{
    public Type4 $type;
}
