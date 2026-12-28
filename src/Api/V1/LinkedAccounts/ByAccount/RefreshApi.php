<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\LinkedAccounts\ByAccount;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\FinancialConnections\Account;
use \StripeSDK\DTOs\V1\LinkedAccounts\ByAccount\Refresh\Post;
use \StripeSDK\Path\V1\LinkedAccounts\ByAccount\Refresh;

final class RefreshApi extends StripeSDK
{
    public static function postByAccount(
        Refresh $path,
        Post $body,
        ?Connector $connector = null,
    ): Account|Error|null {
        /** @var Account|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/linked_accounts/{account}/refresh',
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
