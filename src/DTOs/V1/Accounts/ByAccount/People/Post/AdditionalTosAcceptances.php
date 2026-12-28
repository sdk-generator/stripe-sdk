<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\People\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Accounts\ByAccount\People\Post\AdditionalTosAcceptances\Account;

final class AdditionalTosAcceptances extends DTO
{
    public Account $account;
}
