<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Attributes\Discriminator;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    Account, BankAccount, Card, DeleteCustomersCustomerBankAccountsIdBody, DeletedBankAccount, DeletedCard, Error,
    GetCustomersCustomerBankAccountsResponse200, PostCustomersCustomerBankAccountsBody,
    PostCustomersCustomerBankAccountsIdBody, Source
};
use \StripeSDK\Path\{CustomerIdPath3ab198a2, CustomerIdPath7068c3bd, CustomerPath};
use \StripeSDK\Query\{EndingBeforeExpandLimitStartingAfterQuerybc123874, ExpandQuery};

final class V1CustomersBankAccountsApi extends StripeSDK
{
    public static function getByCustomer(
        CustomerPath $path,
        ?EndingBeforeExpandLimitStartingAfterQuerybc123874 $query = null,
        ?Connector $connector = null,
    ): GetCustomersCustomerBankAccountsResponse200|Error|null {
        /** @var GetCustomersCustomerBankAccountsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/customers/{customer}/bank_accounts',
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
            responses: [200 => GetCustomersCustomerBankAccountsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByCustomer(
        CustomerPath $path,
        PostCustomersCustomerBankAccountsBody|null $body = null,
        ?Connector $connector = null,
    ): Account|BankAccount|Card|Source|Error|null {
        /** @var Account|BankAccount|Card|Source|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/customers/{customer}/bank_accounts',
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
        CustomerIdPath7068c3bd $path,
        DeleteCustomersCustomerBankAccountsIdBody|null $body = null,
        ?Connector $connector = null,
    ): Account|BankAccount|Card|Source|DeletedBankAccount|DeletedCard|Error|null {
        /** @var Account|BankAccount|Card|Source|DeletedBankAccount|DeletedCard|Error|null $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/v1/customers/{customer}/bank_accounts/{id}',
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
        CustomerIdPath3ab198a2 $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): BankAccount|Error|null {
        /** @var BankAccount|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/customers/{customer}/bank_accounts/{id}',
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
            responses: [200 => BankAccount::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByCustomerAndId(
        CustomerIdPath3ab198a2 $path,
        PostCustomersCustomerBankAccountsIdBody|null $body = null,
        ?Connector $connector = null,
    ): Card|BankAccount|Source|Error|null {
        /** @var Card|BankAccount|Source|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/customers/{customer}/bank_accounts/{id}',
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
