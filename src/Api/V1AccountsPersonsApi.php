<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    DeletedPerson, Error, GetAccountsAccountPersonsResponse200, Person, PostAccountsAccountPersonsBody,
    PostAccountsAccountPersonsPersonBody
};
use \StripeSDK\Path\{AccountPath, AccountPersonPath};
use \StripeSDK\Query\{EndingBeforeExpandLimitRelationshipStartingAfterQuery, ExpandQuery};

final class V1AccountsPersonsApi extends StripeSDK
{
    public static function getByAccount(
        AccountPath $path,
        ?EndingBeforeExpandLimitRelationshipStartingAfterQuery $query = null,
        ?Connector $connector = null,
    ): GetAccountsAccountPersonsResponse200|Error|null {
        /** @var GetAccountsAccountPersonsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/accounts/{account}/persons',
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
            responses: [200 => GetAccountsAccountPersonsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByAccount(
        AccountPath $path,
        PostAccountsAccountPersonsBody|null $body = null,
        ?Connector $connector = null,
    ): Person|Error|null {
        /** @var Person|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/accounts/{account}/persons',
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
            responses: [200 => Person::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function deleteByAccountAndPerson(
        AccountPersonPath $path,
        ?Connector $connector = null,
    ): DeletedPerson|Error|null {
        /** @var DeletedPerson|Error|null $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/v1/accounts/{account}/persons/{person}',
            path: $path,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => DeletedPerson::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByAccountAndPerson(
        AccountPersonPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): Person|Error|null {
        /** @var Person|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/accounts/{account}/persons/{person}',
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
            responses: [200 => Person::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByAccountAndPerson(
        AccountPersonPath $path,
        PostAccountsAccountPersonsPersonBody|null $body = null,
        ?Connector $connector = null,
    ): Person|Error|null {
        /** @var Person|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/accounts/{account}/persons/{person}',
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
            responses: [200 => Person::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
