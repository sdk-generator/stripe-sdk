<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Accounts\ByAccount;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Attributes\Discriminator;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{BankAccount, Card, DeletedBankAccount, DeletedCard, Error};
use \StripeSDK\DTOs\V1\Accounts\ByAccount\ExternalAccounts\Post;
use \StripeSDK\DTOs\V1\Accounts\ByAccount\ExternalAccounts\ById\Post as ByIdPost;
use \StripeSDK\DTOs\V1\Accounts\ByAccount\ExternalAccounts\Get\Response200;
use \StripeSDK\Path\V1\Accounts\ByAccount\ExternalAccounts;
use \StripeSDK\Path\V1\Accounts\ByAccount\ExternalAccounts\ById;
use \StripeSDK\Query\V1\Accounts\ByAccount\ExternalAccounts\Get;
use \StripeSDK\Query\V1\Accounts\ByAccount\ExternalAccounts\ById\Get as ByIdGet;

final class ExternalAccountsApi extends StripeSDK
{
    public static function getByAccount(
        ExternalAccounts $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/accounts/{account}/external_accounts',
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
        ExternalAccounts $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): BankAccount|Card|Error|null {
        /** @var BankAccount|Card|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/accounts/{account}/external_accounts',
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
            responses: [200 => new Discriminator('object', ['bank_account' => BankAccount::class, 'card' => Card::class]), 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function deleteByAccountAndId(
        ById $path,
        ?Connector $connector = null,
    ): DeletedBankAccount|DeletedCard|Error|null {
        /** @var DeletedBankAccount|DeletedCard|Error|null $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/v1/accounts/{account}/external_accounts/{id}',
            path: $path,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => new Discriminator('object', ['bank_account' => DeletedBankAccount::class, 'card' => DeletedCard::class]), 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByAccountAndId(
        ById $path,
        ?ByIdGet $query = null,
        ?Connector $connector = null,
    ): BankAccount|Card|Error|null {
        /** @var BankAccount|Card|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/accounts/{account}/external_accounts/{id}',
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
            responses: [200 => new Discriminator('object', ['bank_account' => BankAccount::class, 'card' => Card::class]), 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByAccountAndId(
        ById $path,
        ByIdPost|null $body = null,
        ?Connector $connector = null,
    ): BankAccount|Card|Error|null {
        /** @var BankAccount|Card|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/accounts/{account}/external_accounts/{id}',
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
            responses: [200 => new Discriminator('object', ['bank_account' => BankAccount::class, 'card' => Card::class]), 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
