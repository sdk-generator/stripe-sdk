<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, TransferReversal};
use \StripeSDK\DTOs\V1\Transfers\ById\Reversals\Post;
use \StripeSDK\DTOs\V1\Transfers\ById\Reversals\Get\Response200;
use \StripeSDK\DTOs\V1\Transfers\ByTransfer\Reversals\ById\Post as Post2;
use \StripeSDK\Path\{IdPathb7a765a9, IdTransferPath};
use \StripeSDK\Query\{EndingBeforeExpandLimitStartingAfterQuery0407303d, ExpandQuery};

final class V1TransfersReversalsApi extends StripeSDK
{
    public static function getById(
        IdPathb7a765a9 $path,
        ?EndingBeforeExpandLimitStartingAfterQuery0407303d $query = null,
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
        IdPathb7a765a9 $path,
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

    public static function getByTransferAndId(
        IdTransferPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): TransferReversal|Error|null {
        /** @var TransferReversal|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/transfers/{transfer}/reversals/{id}',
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
            responses: [200 => TransferReversal::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByTransferAndId(
        IdTransferPath $path,
        Post2|null $body = null,
        ?Connector $connector = null,
    ): TransferReversal|Error|null {
        /** @var TransferReversal|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/transfers/{transfer}/reversals/{id}',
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
