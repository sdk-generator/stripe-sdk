<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Attributes\Discriminator;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    BankAccount, Card, DeletedBankAccount, DeletedCard, Error, PostAccountsAccountBankAccountsBody,
    PostAccountsAccountBankAccountsIdBody
};
use \StripeSDK\Path\{AccountIdPath19cbac07, AccountIdPathf1efd4b5, AccountIdPathf48b0140, AccountPath};
use \StripeSDK\Query\ExpandQuery;

final class V1AccountsBankAccountsApi extends StripeSDK
{
    public static function postByAccount(
        AccountPath $path,
        PostAccountsAccountBankAccountsBody|null $body = null,
        ?Connector $connector = null,
    ): BankAccount|Card|Error|null {
        /** @var BankAccount|Card|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/accounts/{account}/bank_accounts',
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
        AccountIdPath19cbac07 $path,
        ?Connector $connector = null,
    ): DeletedBankAccount|DeletedCard|Error|null {
        /** @var DeletedBankAccount|DeletedCard|Error|null $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/v1/accounts/{account}/bank_accounts/{id}',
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
        AccountIdPathf1efd4b5 $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): BankAccount|Card|Error|null {
        /** @var BankAccount|Card|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/accounts/{account}/bank_accounts/{id}',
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
        AccountIdPathf48b0140 $path,
        PostAccountsAccountBankAccountsIdBody|null $body = null,
        ?Connector $connector = null,
    ): BankAccount|Card|Error|null {
        /** @var BankAccount|Card|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/accounts/{account}/bank_accounts/{id}',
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
