<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\FinancialConnections\Accounts\ByAccount;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\FinancialConnections\Account;
use \StripeSDK\DTOs\V1\FinancialConnections\Accounts\ByAccount\Disconnect\Post;
use \StripeSDK\Path\V1\FinancialConnections\Accounts\ByAccount\Disconnect;

final class DisconnectApi extends StripeSDK
{
    public static function postByAccount(
        Disconnect $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): Account|Error|null {
        /** @var Account|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/financial_connections/accounts/{account}/disconnect',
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
