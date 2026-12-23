<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{DeleteEphemeralKeysKeyBody, EphemeralKey, Error, PostEphemeralKeysBody};
use \StripeSDK\Path\KeyPath;

final class V1EphemeralKeysApi extends StripeSDK
{
    public static function post(
        PostEphemeralKeysBody|null $body = null,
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
        KeyPath $path,
        DeleteEphemeralKeysKeyBody|null $body = null,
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
