<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Apps\Secrets;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Apps\Secret;
use \StripeSDK\DTOs\V1\Apps\Secrets\Delete\Post;

final class DeleteApi extends StripeSDK
{
    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): Secret|Error|null {
        /** @var Secret|Error|null $result */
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
            responses: [200 => Secret::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
