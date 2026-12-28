<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Accounts\ByAccount;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Account, Error};
use \StripeSDK\DTOs\V1\Accounts\ByAccount\Reject\Post;
use \StripeSDK\Path\V1\Accounts\ByAccount\Reject;

final class RejectApi extends StripeSDK
{
    public static function postByAccount(
        Reject $path,
        Post $body,
        ?Connector $connector = null,
    ): Account|Error|null {
        /** @var Account|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/accounts/{account}/reject',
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
