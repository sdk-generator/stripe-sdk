<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\ThreeDSecure\Authentications\ByAuthentication;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\ThreeDSecure\Authentication;
use \StripeSDK\DTOs\V1\ThreeDSecure\Authentications\ByAuthentication\Cancel\Post;
use \StripeSDK\Path\V1\ThreeDSecure\Authentications\ByAuthentication\Cancel;

final class CancelApi extends StripeSDK
{
    public static function postByAuthentication(
        Cancel $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): Authentication|Error|null {
        /** @var Authentication|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/three_d_secure/authentications/{authentication}/cancel',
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
            responses: [200 => Authentication::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
