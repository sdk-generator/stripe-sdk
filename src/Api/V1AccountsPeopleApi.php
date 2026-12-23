<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    DeletedPerson, Error, GetAccountsAccountPeopleResponse200, Person, PostAccountsAccountPeopleBody,
    PostAccountsAccountPeoplePersonBody
};
use \StripeSDK\Path\{AccountPath, AccountPersonPath};
use \StripeSDK\Query\{EndingBeforeExpandLimitRelationshipStartingAfterQuery, ExpandQuery};

final class V1AccountsPeopleApi extends StripeSDK
{
    public static function getByAccount(
        AccountPath $path,
        ?EndingBeforeExpandLimitRelationshipStartingAfterQuery $query = null,
        ?Connector $connector = null,
    ): GetAccountsAccountPeopleResponse200|Error|null {
        /** @var GetAccountsAccountPeopleResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/accounts/{account}/people',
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
            responses: [200 => GetAccountsAccountPeopleResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByAccount(
        AccountPath $path,
        PostAccountsAccountPeopleBody|null $body = null,
        ?Connector $connector = null,
    ): Person|Error|null {
        /** @var Person|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/accounts/{account}/people',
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
            uri: '/v1/accounts/{account}/people/{person}',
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
            uri: '/v1/accounts/{account}/people/{person}',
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
        PostAccountsAccountPeoplePersonBody|null $body = null,
        ?Connector $connector = null,
    ): Person|Error|null {
        /** @var Person|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/accounts/{account}/people/{person}',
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
