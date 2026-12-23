<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tokens\Post\Person;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Tokens\Post\Person\AdditionalTosAcceptances\Account;

final class AdditionalTosAcceptances extends DTO
{
    public Account $account;
}
