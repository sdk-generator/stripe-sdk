<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Issuing;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Issuing\Settlement;
use \StripeSDK\DTOs\V1\Issuing\Settlements\BySettlement\Post;
use \StripeSDK\Path\V1\Issuing\Settlements\BySettlement;
use \StripeSDK\Query\V1\Issuing\Settlements\BySettlement\Get;

final class SettlementsApi extends StripeSDK
{
    public static function getBySettlement(
        BySettlement $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): Settlement|Error|null {
        /** @var Settlement|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/issuing/settlements/{settlement}',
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
            responses: [200 => Settlement::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postBySettlement(
        BySettlement $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): Settlement|Error|null {
        /** @var Settlement|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/issuing/settlements/{settlement}',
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
            responses: [200 => Settlement::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
