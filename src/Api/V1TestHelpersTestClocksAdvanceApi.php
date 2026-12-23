<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\TestHelpers\TestClock;
use \StripeSDK\DTOs\V1\TestHelpers\TestClocks\ByTestClock\Advance\Post;
use \StripeSDK\Path\TestClockPath;

final class V1TestHelpersTestClocksAdvanceApi extends StripeSDK
{
    public static function postByTestClock(
        TestClockPath $path,
        Post $body,
        ?Connector $connector = null,
    ): TestClock|Error|null {
        /** @var TestClock|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/test_helpers/test_clocks/{test_clock}/advance',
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
            responses: [200 => TestClock::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
