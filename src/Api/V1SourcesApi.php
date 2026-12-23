<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, Source};
use \StripeSDK\DTOs\V1\Sources\Post;
use \StripeSDK\DTOs\V1\Sources\BySource\Post as Post2;
use \StripeSDK\Path\SourcePath;
use \StripeSDK\Query\GetSourcesSourceQuery;

final class V1SourcesApi extends StripeSDK
{
    public static function post(
        Post|null $body = null,
        ?Connector $connector = null,
    ): Source|Error|null {
        /** @var Source|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/sources',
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
            responses: [200 => Source::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getBySource(
        SourcePath $path,
        ?GetSourcesSourceQuery $query = null,
        ?Connector $connector = null,
    ): Source|Error|null {
        /** @var Source|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/sources/{source}',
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
            responses: [200 => Source::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postBySource(
        SourcePath $path,
        Post2|null $body = null,
        ?Connector $connector = null,
    ): Source|Error|null {
        /** @var Source|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/sources/{source}',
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
            responses: [200 => Source::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
