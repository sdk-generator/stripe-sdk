<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Customers\ByCustomer\Post;

/**
 * cash_balance_param
 *
 * Balance information and default balance settings for this customer.
 */
final class CashBalanceDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\DTOs\V1\Customers\ByCustomer\Post\CashBalance\BalanceSettingsDTO $settings;
}
