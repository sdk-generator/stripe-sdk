<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Apps\Install;
use \StripeSDK\DTOs\V1\Apps\Installs\Post;
use \StripeSDK\DTOs\V1\Apps\Installs\ById\Post as Post2;
use \StripeSDK\DTOs\V1\Apps\Installs\Get\Response200;
use \StripeSDK\Path\IdPathb7a765a9;
use \StripeSDK\Query\{ExpandQuery, GetAppsInstallsQuery};

final class V1AppsInstallsApi extends StripeSDK
{
    public static function get(
        ?GetAppsInstallsQuery $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/apps/installs',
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
    ): Install|Error|null {
        /** @var Install|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/apps/installs',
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
            responses: [200 => Install::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getById(
        IdPathb7a765a9 $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): Install|Error|null {
        /** @var Install|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/apps/installs/{id}',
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
            responses: [200 => Install::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postById(
        IdPathb7a765a9 $path,
        Post2|null $body = null,
        ?Connector $connector = null,
    ): Install|Error|null {
        /** @var Install|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/apps/installs/{id}',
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
            responses: [200 => Install::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
