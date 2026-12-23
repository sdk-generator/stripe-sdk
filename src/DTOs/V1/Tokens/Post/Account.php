<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tokens\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Tokens\Post\Account\{Company, Individual};
use \StripeSDK\Enums\V1\Tokens\Post\AccountBusinessType;

final class Account extends DTO
{
    public AccountBusinessType $business_type;

    public Company $company;

    public Individual $individual;

    public bool $tos_shown_and_accepted;
}
