<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\TestHelpers\Terminal\Readers\ByReader;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Terminal\Reader;
use \StripeSDK\DTOs\V1\TestHelpers\Terminal\Readers\ByReader\TimeoutInputCollection\Post;
use \StripeSDK\Path\V1\TestHelpers\Terminal\Readers\ByReader\TimeoutInputCollection;

final class TimeoutInputCollectionApi extends StripeSDK
{
    public static function postByReader(
        TimeoutInputCollection $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): Reader|Error|null {
        /** @var Reader|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/test_helpers/terminal/readers/{reader}/timeout_input_collection',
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
            responses: [200 => Reader::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
