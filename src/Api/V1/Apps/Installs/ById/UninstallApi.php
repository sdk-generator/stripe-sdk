<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Apps\Installs\ById;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Apps\Install;
use \StripeSDK\DTOs\V1\Apps\Installs\ById\Uninstall\Post;
use \StripeSDK\Path\V1\Apps\Installs\ById\Uninstall;

final class UninstallApi extends StripeSDK
{
    public static function postById(
        Uninstall $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): Install|Error|null {
        /** @var Install|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/apps/installs/{id}/uninstall',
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
