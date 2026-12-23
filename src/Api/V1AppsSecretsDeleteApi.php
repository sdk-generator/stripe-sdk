<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{AppsSecret, Error, PostAppsSecretsDeleteBody};

final class V1AppsSecretsDeleteApi extends StripeSDK
{
    public static function post(
        PostAppsSecretsDeleteBody $body,
        ?Connector $connector = null,
    ): AppsSecret|Error|null {
        /** @var AppsSecret|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/apps/secrets/delete',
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
            responses: [200 => AppsSecret::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
