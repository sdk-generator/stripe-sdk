<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Accounts\ByAccount\ExternalAccounts;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'bank_account' => 'nested',
        'expand' => 'nested',
        'metadata' => 'deepObject',
    ];

    protected const array VALIDATION = [
        'external_account' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * Either a token, like the ones returned by [Stripe.js](https://stripe.com/docs/js), or a dictionary containing a user's bank account details.
     */
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\ExternalAccounts\Post\BankAccountDTO $bank_account;
    /**
     * When set to true, or if this is the first external account added in this currency, this account becomes the default external account for its currency.
     */
    public bool $default_for_currency;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * A token, like the ones returned by [Stripe.js](https://docs.stripe.com/js) or a dictionary containing a user's external account details (with the options shown below). Please refer to full [documentation](https://stripe.com/docs/api/external_accounts) instead.
     */
    public string $external_account {
        set {
            $this->assigning('external_account', $value);
            $this->external_account = $value;
        }
    }
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\Accounts\ByAccount\ExternalAccounts\Post\ExternalAccountsMetadataMap $metadata;
}
