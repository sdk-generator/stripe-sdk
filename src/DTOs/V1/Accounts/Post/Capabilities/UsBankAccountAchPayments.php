<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\Post\Capabilities;

use \SDKRuntime\Models\DTO;

final class UsBankAccountAchPayments extends DTO
{
    public bool $requested;
}
