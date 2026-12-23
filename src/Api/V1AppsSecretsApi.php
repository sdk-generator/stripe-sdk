<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Apps\Secret;
use \StripeSDK\DTOs\V1\Apps\Secrets\Post;
use \StripeSDK\DTOs\V1\Apps\Secrets\Get\Response200;
use \StripeSDK\Query\GetAppsSecretsQuery;

final class V1AppsSecretsApi extends StripeSDK
{
    public static function get(
        GetAppsSecretsQuery $query,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/apps/secrets',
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
    ): Secret|Error|null {
        /** @var Secret|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/apps/secrets',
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
            responses: [200 => Secret::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
