<?php

declare(strict_types=1);

namespace StripeSDK\V1\FinancialConnections\Accounts\ByAccount;

final class Owners extends \StripeSDK\StripeAPISDK
{
    /** GET /v1/financial_connections/accounts/{account}/owners [operationId: GetFinancialConnectionsAccountsAccountOwners] */
    /**
     * List Account Owners
     *
     * <p>Lists all owners for a given <code>Account</code></p>
     */
    public static function get(string $account, \StripeSDK\Bodies\Form\V1\FinancialConnections\Accounts\ByAccount\Owners\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\FinancialConnections\Accounts\ByAccount\Owners\Get $query = null): \StripeSDK\Responses\V1\FinancialConnections\Accounts\ByAccount\Owners\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\FinancialConnections\Accounts\ByAccount\Owners::class)->get($account, $body, $query);
    }
}
