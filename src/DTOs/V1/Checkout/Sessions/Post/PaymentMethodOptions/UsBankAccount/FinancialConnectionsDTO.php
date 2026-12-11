<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\UsBankAccount;

/**
 * linked_account_options_param
 */
final class FinancialConnectionsDTO extends \SDKGenerator\Runtime\DTO
{
    public \StripeSDK\Collections\PermissionsEnumArray $permissions;
    public \StripeSDK\Collections\PrefetchEnumArray $prefetch;
}
