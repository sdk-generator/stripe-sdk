<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetTopupsResponse200, PostTopupsBody, PostTopupsTopupBody, Topup};
use \StripeSDK\Path\TopupPath;
use \StripeSDK\Query\{ExpandQuery, GetTopupsQuery};

final class V1TopupsApi extends StripeSDK
{
    public static function get(
        ?GetTopupsQuery $query = null,
        ?Connector $connector = null,
    ): GetTopupsResponse200|Error|null {
        /** @var GetTopupsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/topups',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetTopupsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostTopupsBody $body,
        ?Connector $connector = null,
    ): Topup|Error|null {
        /** @var Topup|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/topups',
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
            responses: [200 => Topup::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByTopup(
        TopupPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): Topup|Error|null {
        /** @var Topup|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/topups/{topup}',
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
            responses: [200 => Topup::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByTopup(
        TopupPath $path,
        PostTopupsTopupBody|null $body = null,
        ?Connector $connector = null,
    ): Topup|Error|null {
        /** @var Topup|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/topups/{topup}',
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
            responses: [200 => Topup::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
