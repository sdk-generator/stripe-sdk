<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type4;

final class PostAccountsBodyControllerStripeDashboard extends DTO
{
    public Type4 $type;
}
