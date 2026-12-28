<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{EphemeralKey, Error};
use \StripeSDK\DTOs\V1\EphemeralKeys\Post;
use \StripeSDK\DTOs\V1\EphemeralKeys\ByKey\Delete;
use \StripeSDK\Path\V1\EphemeralKeys\ByKey;

final class EphemeralKeysApi extends StripeSDK
{
    public static function post(
        Post|null $body = null,
        ?Connector $connector = null,
    ): EphemeralKey|Error|null {
        /** @var EphemeralKey|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/ephemeral_keys',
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
            responses: [200 => EphemeralKey::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function deleteByKey(
        ByKey $path,
        Delete|null $body = null,
        ?Connector $connector = null,
    ): EphemeralKey|Error|null {
        /** @var EphemeralKey|Error|null $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/v1/ephemeral_keys/{key}',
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
            responses: [200 => EphemeralKey::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
