<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\TestHelpers\Terminal\Readers\ByReader;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Terminal\Reader;
use \StripeSDK\DTOs\V1\TestHelpers\Terminal\Readers\ByReader\SucceedInputCollection\Post;
use \StripeSDK\Path\V1\TestHelpers\Terminal\Readers\ByReader\SucceedInputCollection;

final class SucceedInputCollectionApi extends StripeSDK
{
    public static function postByReader(
        SucceedInputCollection $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): Reader|Error|null {
        /** @var Reader|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/test_helpers/terminal/readers/{reader}/succeed_input_collection',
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
