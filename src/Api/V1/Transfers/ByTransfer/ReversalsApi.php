<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Transfers\ByTransfer;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, TransferReversal};
use \StripeSDK\DTOs\V1\Transfers\ByTransfer\Reversals\ById\Post;
use \StripeSDK\Path\V1\Transfers\ByTransfer\Reversals\ById;
use \StripeSDK\Query\V1\Transfers\ByTransfer\Reversals\ById\Get;

final class ReversalsApi extends StripeSDK
{
    public static function getByTransferAndId(
        ById $path,
        ?Get $query = null,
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
        ById $path,
        Post|null $body = null,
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
