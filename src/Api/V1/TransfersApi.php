<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, Transfer};
use \StripeSDK\DTOs\V1\Transfers\Post;
use \StripeSDK\DTOs\V1\Transfers\ByTransfer\Post as ByTransferPost;
use \StripeSDK\DTOs\V1\Transfers\Get\Response200;
use \StripeSDK\Path\V1\Transfers\ByTransfer;
use \StripeSDK\Query\V1\Transfers\Get;
use \StripeSDK\Query\V1\Transfers\ByTransfer\Get as ByTransferGet;

final class TransfersApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        Post $body,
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
        ByTransfer $path,
        ?ByTransferGet $query = null,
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
        ByTransfer $path,
        ByTransferPost|null $body = null,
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
