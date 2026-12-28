<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Accounts\ByAccount;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, LoginLink};
use \StripeSDK\DTOs\V1\Accounts\ByAccount\LoginLinks\Post;
use \StripeSDK\Path\V1\Accounts\ByAccount\LoginLinks;

final class LoginLinksApi extends StripeSDK
{
    public static function postByAccount(
        LoginLinks $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): LoginLink|Error|null {
        /** @var LoginLink|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/accounts/{account}/login_links',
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
            responses: [200 => LoginLink::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
