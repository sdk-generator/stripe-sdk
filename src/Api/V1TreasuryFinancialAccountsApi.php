<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    Error, GetTreasuryFinancialAccountsResponse200, PostTreasuryFinancialAccountsBody,
    PostTreasuryFinancialAccountsFinancialAccountBody, TreasuryFinancialAccount
};
use \StripeSDK\Path\FinancialAccountPath;
use \StripeSDK\Query\{ExpandQuery, GetTreasuryFinancialAccountsQuery};

final class V1TreasuryFinancialAccountsApi extends StripeSDK
{
    public static function get(
        ?GetTreasuryFinancialAccountsQuery $query = null,
        ?Connector $connector = null,
    ): GetTreasuryFinancialAccountsResponse200|Error|null {
        /** @var GetTreasuryFinancialAccountsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/treasury/financial_accounts',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetTreasuryFinancialAccountsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostTreasuryFinancialAccountsBody $body,
        ?Connector $connector = null,
    ): TreasuryFinancialAccount|Error|null {
        /** @var TreasuryFinancialAccount|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/treasury/financial_accounts',
            body: $body,
            contentType: 'application/x-www-form-urlencoded',
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => TreasuryFinancialAccount::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByFinancialAccount(
        FinancialAccountPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): TreasuryFinancialAccount|Error|null {
        /** @var TreasuryFinancialAccount|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/treasury/financial_accounts/{financial_account}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => TreasuryFinancialAccount::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByFinancialAccount(
        FinancialAccountPath $path,
        PostTreasuryFinancialAccountsFinancialAccountBody|null $body = null,
        ?Connector $connector = null,
    ): TreasuryFinancialAccount|Error|null {
        /** @var TreasuryFinancialAccount|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/treasury/financial_accounts/{financial_account}',
            path: $path,
            body: $body,
            contentType: 'application/x-www-form-urlencoded',
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => TreasuryFinancialAccount::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
