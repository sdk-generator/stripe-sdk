<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Sources\BySource;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, Source};
use \StripeSDK\DTOs\V1\Sources\BySource\Verify\Post;
use \StripeSDK\Path\V1\Sources\BySource\Verify;

final class VerifyApi extends StripeSDK
{
    public static function postBySource(
        Verify $path,
        Post $body,
        ?Connector $connector = null,
    ): Source|Error|null {
        /** @var Source|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/sources/{source}/verify',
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
