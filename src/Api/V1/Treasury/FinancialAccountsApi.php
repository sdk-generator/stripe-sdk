<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Treasury;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Treasury\FinancialAccount;
use \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\Post;
use \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Post as ByFinancialAccountPost;
use \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\Get\Response200;
use \StripeSDK\Path\V1\Treasury\FinancialAccounts\ByFinancialAccount;
use \StripeSDK\Query\V1\Treasury\FinancialAccounts\Get;
use \StripeSDK\Query\V1\Treasury\FinancialAccounts\ByFinancialAccount\Get as ByFinancialAccountGet;

final class FinancialAccountsApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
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
        ByFinancialAccount $path,
        ?ByFinancialAccountGet $query = null,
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
        ByFinancialAccount $path,
        ByFinancialAccountPost|null $body = null,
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
