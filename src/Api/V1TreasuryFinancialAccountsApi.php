<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Treasury\FinancialAccount;
use \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\Post;
use \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Post as Post2;
use \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\Get\Response200;
use \StripeSDK\Path\FinancialAccountPath;
use \StripeSDK\Query\{ExpandQuery, GetTreasuryFinancialAccountsQuery};

final class V1TreasuryFinancialAccountsApi extends StripeSDK
{
    public static function get(
        ?GetTreasuryFinancialAccountsQuery $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): FinancialAccount|Error|null {
        /** @var FinancialAccount|Error|null $result */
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
            responses: [200 => FinancialAccount::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByFinancialAccount(
        FinancialAccountPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): FinancialAccount|Error|null {
        /** @var FinancialAccount|Error|null $result */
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
            responses: [200 => FinancialAccount::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByFinancialAccount(
        FinancialAccountPath $path,
        Post2|null $body = null,
        ?Connector $connector = null,
    ): FinancialAccount|Error|null {
        /** @var FinancialAccount|Error|null $result */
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
            responses: [200 => FinancialAccount::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
