<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{AccountLink, Error};
use \StripeSDK\DTOs\V1\AccountLinks\Post;

final class AccountLinksApi extends StripeSDK
{
    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): AccountLink|Error|null {
        /** @var AccountLink|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/account_links',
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
            responses: [200 => AccountLink::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
