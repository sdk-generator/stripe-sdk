<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\AccountSessions;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'components' => 'nested',
        'expand' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'account',
        'components',
    ];

    /**
     * The identifier of the account to create an Account Session for.
     */
    public string $account;
    /**
     * Each key of the dictionary represents an embedded component, and each embedded component maps to its configuration (e.g. whether it has been enabled or not).
     */
    public \StripeSDK\DTOs\V1\AccountSessions\Post\AccountSessionsComponentsDTO $components;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
}
