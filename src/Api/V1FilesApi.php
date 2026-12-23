<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, File};
use \StripeSDK\DTOs\V1\Files\Post;
use \StripeSDK\DTOs\V1\Files\Get\Response200;
use \StripeSDK\Path\FilePath;
use \StripeSDK\Query\{ExpandQuery, GetFilesQuery};

final class V1FilesApi extends StripeSDK
{
    public static function get(
        ?GetFilesQuery $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/files',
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
        string|int|null $server = 'https://files.stripe.com',
    ): File|Error|null {
        /** @var File|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/files',
            body: $body,
            contentType: 'multipart/form-data',
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => File::class, 'default' => Error::class],
            connector: self::connection($connector, $server),
        );
        return $result;
    }

    public static function getByFile(
        FilePath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): File|Error|null {
        /** @var File|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/files/{file}',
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
            responses: [200 => File::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
