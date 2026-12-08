<?php

declare(strict_types=1);

namespace StripeSDK\V1;

final class LinkedAccounts extends \StripeSDK\StripeAPISDK
{
    /** GET /v1/linked_accounts [operationId: GetLinkedAccounts] */
    /**
     * List Accounts
     *
     * <p>Returns a list of Financial Connections <code>Account</code> objects.</p>
     */
    public static function get(\StripeSDK\Bodies\Form\V1\LinkedAccounts\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\LinkedAccounts\Get $query = null): \StripeSDK\Responses\V1\LinkedAccounts\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\LinkedAccounts::class)->get($body, $query);
    }

    /** GET /v1/linked_accounts/{account} [operationId: GetLinkedAccountsAccount] */
    /**
     * Retrieve an Account
     *
     * <p>Retrieves the details of a Financial Connections <code>Account</code>.</p>
     */
    public static function getByAccount(string $account, \StripeSDK\Bodies\Form\V1\LinkedAccounts\ByAccount\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\LinkedAccounts\ByAccount\Get $query = null): \StripeSDK\DTOs\FinancialConnections\Account|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\LinkedAccounts::class)->getByAccount($account, $body, $query);
    }
}
