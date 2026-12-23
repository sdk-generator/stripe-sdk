<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetTransfersResponse200, PostTransfersBody, PostTransfersTransferBody, Transfer};
use \StripeSDK\Path\TransferPath;
use \StripeSDK\Query\{ExpandQuery, GetTransfersQuery};

final class V1TransfersApi extends StripeSDK
{
    public static function get(
        ?GetTransfersQuery $query = null,
        ?Connector $connector = null,
    ): GetTransfersResponse200|Error|null {
        /** @var GetTransfersResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/transfers',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetTransfersResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostTransfersBody $body,
        ?Connector $connector = null,
    ): Transfer|Error|null {
        /** @var Transfer|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/transfers',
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
            responses: [200 => Transfer::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByTransfer(
        TransferPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): Transfer|Error|null {
        /** @var Transfer|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/transfers/{transfer}',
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
            responses: [200 => Transfer::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByTransfer(
        TransferPath $path,
        PostTransfersTransferBody|null $body = null,
        ?Connector $connector = null,
    ): Transfer|Error|null {
        /** @var Transfer|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/transfers/{transfer}',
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
            responses: [200 => Transfer::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
