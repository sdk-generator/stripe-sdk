<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Issuing;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Issuing\Cardholder;
use \StripeSDK\DTOs\V1\Issuing\Cardholders\Post;
use \StripeSDK\DTOs\V1\Issuing\Cardholders\ByCardholder\Post as ByCardholderPost;
use \StripeSDK\DTOs\V1\Issuing\Cardholders\Get\Response200;
use \StripeSDK\Path\V1\Issuing\Cardholders\ByCardholder;
use \StripeSDK\Query\V1\Issuing\Cardholders\Get;
use \StripeSDK\Query\V1\Issuing\Cardholders\ByCardholder\Get as ByCardholderGet;

final class CardholdersApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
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
        ByCardholder $path,
        ?ByCardholderGet $query = null,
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
        ByCardholder $path,
        ByCardholderPost|null $body = null,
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
