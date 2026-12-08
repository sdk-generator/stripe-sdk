<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\Post;

/**
 * account_groups_specs
 *
 * A hash of account group type to tokens. These are account groups this account should be added to.
 */
final class AccountsGroupsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Accounts\Post\Groups\PaymentsPricingDTO $payments_pricing;
}
