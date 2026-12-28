<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Customers\ByCustomer\BankAccounts\ById;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{BankAccount, Error};
use \StripeSDK\DTOs\V1\Customers\ByCustomer\BankAccounts\ById\Verify\Post;
use \StripeSDK\Path\V1\Customers\ByCustomer\BankAccounts\ById\Verify;

final class VerifyApi extends StripeSDK
{
    public static function postByCustomerAndId(
        Verify $path,
        Post|null $body = null,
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
