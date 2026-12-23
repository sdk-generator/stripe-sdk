<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\DeletedTestHelpers\TestClock as TestClock2;
use \StripeSDK\DTOs\TestHelpers\TestClock;
use \StripeSDK\DTOs\V1\TestHelpers\TestClocks\Post;
use \StripeSDK\DTOs\V1\TestHelpers\TestClocks\Get\Response200;
use \StripeSDK\Path\TestClockPath;
use \StripeSDK\Query\{EndingBeforeExpandLimitStartingAfterQuery0407303d, ExpandQuery};

final class V1TestHelpersTestClocksApi extends StripeSDK
{
    public static function get(
        ?EndingBeforeExpandLimitStartingAfterQuery0407303d $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/test_helpers/test_clocks',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): TestClock|Error|null {
        /** @var TestClock|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/test_helpers/test_clocks',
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

    public static function deleteByTestClock(
        TestClockPath $path,
        ?Connector $connector = null,
    ): TestClock2|Error|null {
        /** @var TestClock2|Error|null $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/v1/test_helpers/test_clocks/{test_clock}',
            path: $path,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => TestClock2::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByTestClock(
        TestClockPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): TestClock|Error|null {
        /** @var TestClock|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/test_helpers/test_clocks/{test_clock}',
            path: $path,
            query: $query,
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
