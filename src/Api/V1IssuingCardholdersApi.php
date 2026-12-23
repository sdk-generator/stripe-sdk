<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Issuing\Cardholder;
use \StripeSDK\DTOs\V1\Issuing\Cardholders\Post;
use \StripeSDK\DTOs\V1\Issuing\Cardholders\ByCardholder\Post as Post2;
use \StripeSDK\DTOs\V1\Issuing\Cardholders\Get\Response200;
use \StripeSDK\Path\CardholderPath;
use \StripeSDK\Query\{ExpandQuery, GetIssuingCardholdersQuery};

final class V1IssuingCardholdersApi extends StripeSDK
{
    public static function get(
        ?GetIssuingCardholdersQuery $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/issuing/cardholders',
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
    ): Cardholder|Error|null {
        /** @var Cardholder|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/issuing/cardholders',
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
            responses: [200 => Cardholder::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByCardholder(
        CardholderPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): Cardholder|Error|null {
        /** @var Cardholder|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/issuing/cardholders/{cardholder}',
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
            responses: [200 => Cardholder::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByCardholder(
        CardholderPath $path,
        Post2|null $body = null,
        ?Connector $connector = null,
    ): Cardholder|Error|null {
        /** @var Cardholder|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/issuing/cardholders/{cardholder}',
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
            responses: [200 => Cardholder::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
