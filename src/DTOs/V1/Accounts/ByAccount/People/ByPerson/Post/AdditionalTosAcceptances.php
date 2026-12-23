<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\People\ByPerson\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Accounts\ByAccount\People\ByPerson\Post\AdditionalTosAcceptances\Account;

final class AdditionalTosAcceptances extends DTO
{
    public Account $account;
}
