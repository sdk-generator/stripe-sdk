<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{BankAccount, Error, PostCustomersCustomerBankAccountsIdVerifyBody};
use \StripeSDK\Path\CustomerIdPath3ab198a2;

final class V1CustomersBankAccountsVerifyApi extends StripeSDK
{
    public static function postByCustomerAndId(
        CustomerIdPath3ab198a2 $path,
        PostCustomersCustomerBankAccountsIdVerifyBody|null $body = null,
        ?Connector $connector = null,
    ): BankAccount|Error|null {
        /** @var BankAccount|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/customers/{customer}/bank_accounts/{id}/verify',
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
            responses: [200 => BankAccount::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
