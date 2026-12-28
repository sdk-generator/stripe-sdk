<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Accounts\ByAccount;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Account, Error};
use \StripeSDK\DTOs\V1\Accounts\ByAccount\Unreject\Post;
use \StripeSDK\Path\V1\Accounts\ByAccount\Unreject;

final class UnrejectApi extends StripeSDK
{
    public static function postByAccount(
        Unreject $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): Account|Error|null {
        /** @var Account|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/accounts/{account}/unreject',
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
