<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Capabilities;

use \SDKRuntime\Models\DTO;

final class BankTransferPayments extends DTO
{
    public bool $requested;
}
