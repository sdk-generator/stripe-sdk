<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Account, DeletedAccount, Error, GetAccountsResponse200, PostAccountsAccountBody, PostAccountsBody};
use \StripeSDK\Path\AccountPath;
use \StripeSDK\Query\{ExpandQuery, GetAccountsQuery};

final class V1AccountsApi extends StripeSDK
{
    public static function get(
        ?GetAccountsQuery $query = null,
        ?Connector $connector = null,
    ): GetAccountsResponse200|Error|null {
        /** @var GetAccountsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/accounts',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetAccountsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostAccountsBody|null $body = null,
        ?Connector $connector = null,
    ): Account|Error|null {
        /** @var Account|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/accounts',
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
            responses: [200 => Account::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function deleteByAccount(
        AccountPath $path,
        ?Connector $connector = null,
    ): DeletedAccount|Error|null {
        /** @var DeletedAccount|Error|null $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/v1/accounts/{account}',
            path: $path,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => DeletedAccount::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByAccount(
        AccountPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): Account|Error|null {
        /** @var Account|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/accounts/{account}',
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
            responses: [200 => Account::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByAccount(
        AccountPath $path,
        PostAccountsAccountBody|null $body = null,
        ?Connector $connector = null,
    ): Account|Error|null {
        /** @var Account|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/accounts/{account}',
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
            responses: [200 => Account::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
