<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{AppsInstall, Error, GetAppsInstallsResponse200, PostAppsInstallsBody, PostAppsInstallsIdBody};
use \StripeSDK\Path\IdPathb7a765a9;
use \StripeSDK\Query\{ExpandQuery, GetAppsInstallsQuery};

final class V1AppsInstallsApi extends StripeSDK
{
    public static function get(
        ?GetAppsInstallsQuery $query = null,
        ?Connector $connector = null,
    ): GetAppsInstallsResponse200|Error|null {
        /** @var GetAppsInstallsResponse200|Error|null $result */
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
            responses: [200 => GetAppsInstallsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostAppsInstallsBody $body,
        ?Connector $connector = null,
    ): AppsInstall|Error|null {
        /** @var AppsInstall|Error|null $result */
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
            responses: [200 => AppsInstall::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getById(
        IdPathb7a765a9 $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): AppsInstall|Error|null {
        /** @var AppsInstall|Error|null $result */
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
            responses: [200 => AppsInstall::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postById(
        IdPathb7a765a9 $path,
        PostAppsInstallsIdBody|null $body = null,
        ?Connector $connector = null,
    ): AppsInstall|Error|null {
        /** @var AppsInstall|Error|null $result */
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
            responses: [200 => AppsInstall::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
