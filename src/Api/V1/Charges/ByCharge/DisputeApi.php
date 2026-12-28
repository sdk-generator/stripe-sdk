<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Charges\ByCharge;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Dispute as DTOsDispute, Error};
use \StripeSDK\DTOs\V1\Charges\ByCharge\Dispute\Post;
use \StripeSDK\Path\V1\Charges\ByCharge\Dispute;
use \StripeSDK\Query\V1\Charges\ByCharge\Dispute\Get;

final class DisputeApi extends StripeSDK
{
    public static function getByCharge(
        Dispute $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): DTOsDispute|Error|null {
        /** @var DTOsDispute|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/charges/{charge}/dispute',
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
            responses: [200 => DTOsDispute::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByCharge(
        Dispute $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): DTOsDispute|Error|null {
        /** @var DTOsDispute|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/charges/{charge}/dispute',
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
            responses: [200 => DTOsDispute::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
