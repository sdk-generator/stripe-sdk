<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Transfers\ById;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, TransferReversal};
use \StripeSDK\DTOs\V1\Transfers\ById\Reversals\Post;
use \StripeSDK\DTOs\V1\Transfers\ById\Reversals\Get\Response200;
use \StripeSDK\Path\V1\Transfers\ById\Reversals;
use \StripeSDK\Query\V1\Transfers\ById\Reversals\Get;

final class ReversalsApi extends StripeSDK
{
    public static function getById(
        Reversals $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/transfers/{id}/reversals',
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postById(
        Reversals $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): TransferReversal|Error|null {
        /** @var TransferReversal|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/transfers/{id}/reversals',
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
            responses: [200 => TransferReversal::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
