<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\ThreeDSecure;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\ThreeDSecure\Authentication;
use \StripeSDK\DTOs\V1\ThreeDSecure\Authentications\Post;
use \StripeSDK\DTOs\V1\ThreeDSecure\Authentications\Get\Response200;
use \StripeSDK\Path\V1\ThreeDSecure\Authentications\ByAuthentication;
use \StripeSDK\Query\V1\ThreeDSecure\Authentications\Get;
use \StripeSDK\Query\V1\ThreeDSecure\Authentications\ByAuthentication\Get as ByAuthenticationGet;

final class AuthenticationsApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/three_d_secure/authentications',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): Authentication|Error|null {
        /** @var Authentication|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/three_d_secure/authentications',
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

    public static function getByAuthentication(
        ByAuthentication $path,
        ?ByAuthenticationGet $query = null,
        ?Connector $connector = null,
    ): Authentication|Error|null {
        /** @var Authentication|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/three_d_secure/authentications/{authentication}',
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
            responses: [200 => Authentication::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
