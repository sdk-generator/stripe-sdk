<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, Source};
use \StripeSDK\DTOs\V1\Sources\BySource\Verify\Post;
use \StripeSDK\Path\SourcePath;

final class V1SourcesVerifyApi extends StripeSDK
{
    public static function postBySource(
        SourcePath $path,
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
