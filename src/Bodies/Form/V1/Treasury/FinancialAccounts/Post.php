<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Treasury\FinancialAccounts;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
        'features' => 'nested',
        'metadata' => 'deepObject',
        'nickname' => 'nested',
        'platform_restrictions' => 'nested',
        'supported_currencies' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'supported_currencies',
    ];

    protected const array VALIDATION = [
        'nickname' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * Encodes whether a FinancialAccount has access to a particular feature. Stripe or the platform can control features via the requested field.
     */
    public \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\Post\FinancialAccountsFeaturesDTO $features;
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\Post\FinancialAccountsMetadataMap $metadata;
    /**
     * The nickname for the FinancialAccount.
     */
    public string|\SDKGenerator\Runtime\Clear $nickname {
        set {
            $this->assigning('nickname', $value);
            $this->nickname = $value;
        }
    }
    /**
     * The set of functionalities that the platform can restrict on the FinancialAccount.
     */
    public \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\Post\PlatformRestrictionsDTO $platform_restrictions;
    /**
     * The currencies the FinancialAccount can hold a balance in.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $supported_currencies;
}
