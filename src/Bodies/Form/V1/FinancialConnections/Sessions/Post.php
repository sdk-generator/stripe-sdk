<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\FinancialConnections\Sessions;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'account_holder' => 'nested',
        'expand' => 'nested',
        'filters' => 'nested',
        'limits' => 'nested',
        'manual_entry' => 'nested',
        'permissions' => 'nested',
        'prefetch' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'account_holder',
        'permissions',
    ];

    protected const array VALIDATION = [
        'return_url' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * The account holder to link accounts for.
     */
    public \StripeSDK\DTOs\V1\FinancialConnections\Sessions\Post\AccountHolderDTO $account_holder;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * Filters to restrict the kinds of accounts to collect.
     */
    public \StripeSDK\DTOs\V1\FinancialConnections\Sessions\Post\SessionsFiltersDTO $filters;
    /**
     * Settings for configuring Session-specific limits.
     */
    public \StripeSDK\DTOs\V1\FinancialConnections\Sessions\Post\SessionsLimitsDTO $limits;
    /**
     * Customize manual entry behavior
     */
    public \StripeSDK\DTOs\V1\FinancialConnections\Sessions\Post\ManualEntryDTO $manual_entry;
    /**
     * List of data features that you would like to request access to.
     *
     * Possible values are `balances`, `transactions`, `ownership`, and `payment_method`.
     */
    public \StripeSDK\Collections\PermissionsEnumArray $permissions;
    /**
     * List of data features that you would like to retrieve upon account creation.
     */
    public \StripeSDK\Collections\PrefetchEnumArray $prefetch;
    /**
     * For webview integrations only. Upon completing OAuth login in the native browser, the user will be redirected to this URL to return to your app.
     */
    public string $return_url {
        set {
            $this->assigning('return_url', $value);
            $this->return_url = $value;
        }
    }
}
