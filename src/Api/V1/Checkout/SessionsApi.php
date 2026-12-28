<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Checkout;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Checkout\Session;
use \StripeSDK\DTOs\V1\Checkout\Sessions\Post;
use \StripeSDK\DTOs\V1\Checkout\Sessions\BySession\Post as SessionsBySessionPost;
use \StripeSDK\DTOs\V1\Checkout\Sessions\Get\Response200;
use \StripeSDK\Path\V1\Checkout\Sessions\BySession\{Get as BySessionGet, Post as BySessionPost};
use \StripeSDK\Query\V1\Checkout\Sessions\Get;
use \StripeSDK\Query\V1\Checkout\Sessions\BySession\Get as SessionsBySessionGet;

final class SessionsApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/checkout/sessions',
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
        Post|null $body = null,
        ?Connector $connector = null,
    ): Session|Error|null {
        /** @var Session|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/checkout/sessions',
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
            responses: [200 => Session::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getBySession(
        BySessionGet $path,
        ?SessionsBySessionGet $query = null,
        ?Connector $connector = null,
    ): Session|Error|null {
        /** @var Session|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/checkout/sessions/{session}',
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
            responses: [200 => Session::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postBySession(
        BySessionPost $path,
        SessionsBySessionPost|null $body = null,
        ?Connector $connector = null,
    ): Session|Error|null {
        /** @var Session|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/checkout/sessions/{session}',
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
            responses: [200 => Session::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
