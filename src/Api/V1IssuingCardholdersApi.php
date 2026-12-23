<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    Error, GetIssuingCardholdersResponse200, IssuingCardholder, PostIssuingCardholdersBody,
    PostIssuingCardholdersCardholderBody
};
use \StripeSDK\Path\CardholderPath;
use \StripeSDK\Query\{ExpandQuery, GetIssuingCardholdersQuery};

final class V1IssuingCardholdersApi extends StripeSDK
{
    public static function get(
        ?GetIssuingCardholdersQuery $query = null,
        ?Connector $connector = null,
    ): GetIssuingCardholdersResponse200|Error|null {
        /** @var GetIssuingCardholdersResponse200|Error|null $result */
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
            responses: [200 => GetIssuingCardholdersResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostIssuingCardholdersBody $body,
        ?Connector $connector = null,
    ): IssuingCardholder|Error|null {
        /** @var IssuingCardholder|Error|null $result */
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
            responses: [200 => IssuingCardholder::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByCardholder(
        CardholderPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): IssuingCardholder|Error|null {
        /** @var IssuingCardholder|Error|null $result */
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
            responses: [200 => IssuingCardholder::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByCardholder(
        CardholderPath $path,
        PostIssuingCardholdersCardholderBody|null $body = null,
        ?Connector $connector = null,
    ): IssuingCardholder|Error|null {
        /** @var IssuingCardholder|Error|null $result */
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
            responses: [200 => IssuingCardholder::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
