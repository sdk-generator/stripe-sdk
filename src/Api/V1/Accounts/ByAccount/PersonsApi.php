<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Accounts\ByAccount;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{DeletedPerson, Error, Person};
use \StripeSDK\DTOs\V1\Accounts\ByAccount\Persons\Post;
use \StripeSDK\DTOs\V1\Accounts\ByAccount\Persons\ByPerson\Post as ByPersonPost;
use \StripeSDK\DTOs\V1\Accounts\ByAccount\Persons\Get\Response200;
use \StripeSDK\Path\V1\Accounts\ByAccount\Persons;
use \StripeSDK\Path\V1\Accounts\ByAccount\Persons\ByPerson;
use \StripeSDK\Query\V1\Accounts\ByAccount\Persons\Get;
use \StripeSDK\Query\V1\Accounts\ByAccount\Persons\ByPerson\Get as ByPersonGet;

final class PersonsApi extends StripeSDK
{
    public static function getByAccount(
        Persons $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByAccount(
        Persons $path,
        Post|null $body = null,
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
        ByPerson $path,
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
        ByPerson $path,
        ?ByPersonGet $query = null,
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
        ByPerson $path,
        ByPersonPost|null $body = null,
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
