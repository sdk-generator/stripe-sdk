<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Customers\ByCustomer;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Attributes\Discriminator;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Account, BankAccount, Card, DeletedBankAccount, DeletedCard, Error, Source};
use \StripeSDK\DTOs\V1\Customers\ByCustomer\Sources\Post;
use \StripeSDK\DTOs\V1\Customers\ByCustomer\Sources\ById\{Delete as ByIdDelete, Post as SourcesByIdPost};
use \StripeSDK\DTOs\V1\Customers\ByCustomer\Sources\Get\Response200;
use \StripeSDK\Path\V1\Customers\ByCustomer\Sources;
use \StripeSDK\Path\V1\Customers\ByCustomer\Sources\ById\{Delete, Get as ByIdGet, Post as ByIdPost};
use \StripeSDK\Query\V1\Customers\ByCustomer\Sources\Get;
use \StripeSDK\Query\V1\Customers\ByCustomer\Sources\ById\Get as SourcesByIdGet;

final class SourcesApi extends StripeSDK
{
    public static function getByCustomer(
        Sources $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/customers/{customer}/sources',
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

    public static function postByCustomer(
        Sources $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): Account|BankAccount|Card|Source|Error|null {
        /** @var Account|BankAccount|Card|Source|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/customers/{customer}/sources',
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
            responses: [200 => new Discriminator('object', ['account' => Account::class, 'bank_account' => BankAccount::class, 'card' => Card::class, 'source' => Source::class]), 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function deleteByCustomerAndId(
        Delete $path,
        ByIdDelete|null $body = null,
        ?Connector $connector = null,
    ): Account|BankAccount|Card|Source|DeletedBankAccount|DeletedCard|Error|null {
        /** @var Account|BankAccount|Card|Source|DeletedBankAccount|DeletedCard|Error|null $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/v1/customers/{customer}/sources/{id}',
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
            responses: [200 => new Discriminator('object', ['account' => Account::class, 'bank_account' => new Discriminator('deleted', ['true' => DeletedBankAccount::class], whenMissing: BankAccount::class), 'card' => new Discriminator('deleted', ['true' => DeletedCard::class], whenMissing: Card::class), 'source' => Source::class]), 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByCustomerAndId(
        ByIdGet $path,
        ?SourcesByIdGet $query = null,
        ?Connector $connector = null,
    ): Account|BankAccount|Card|Source|Error|null {
        /** @var Account|BankAccount|Card|Source|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/customers/{customer}/sources/{id}',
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
            responses: [200 => new Discriminator('object', ['account' => Account::class, 'bank_account' => BankAccount::class, 'card' => Card::class, 'source' => Source::class]), 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByCustomerAndId(
        ByIdPost $path,
        SourcesByIdPost|null $body = null,
        ?Connector $connector = null,
    ): Card|BankAccount|Source|Error|null {
        /** @var Card|BankAccount|Source|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/customers/{customer}/sources/{id}',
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
            responses: [200 => new Discriminator('object', ['card' => Card::class, 'bank_account' => BankAccount::class, 'source' => Source::class]), 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
