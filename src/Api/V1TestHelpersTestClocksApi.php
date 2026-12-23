<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    DeletedTestHelpersTestClock, Error, GetTestHelpersTestClocksResponse200, PostTestHelpersTestClocksBody,
    TestHelpersTestClock
};
use \StripeSDK\Path\TestClockPath;
use \StripeSDK\Query\{EndingBeforeExpandLimitStartingAfterQuery0407303d, ExpandQuery};

final class V1TestHelpersTestClocksApi extends StripeSDK
{
    public static function get(
        ?EndingBeforeExpandLimitStartingAfterQuery0407303d $query = null,
        ?Connector $connector = null,
    ): GetTestHelpersTestClocksResponse200|Error|null {
        /** @var GetTestHelpersTestClocksResponse200|Error|null $result */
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
            responses: [200 => GetTestHelpersTestClocksResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostTestHelpersTestClocksBody $body,
        ?Connector $connector = null,
    ): TestHelpersTestClock|Error|null {
        /** @var TestHelpersTestClock|Error|null $result */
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
            responses: [200 => TestHelpersTestClock::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function deleteByTestClock(
        TestClockPath $path,
        ?Connector $connector = null,
    ): DeletedTestHelpersTestClock|Error|null {
        /** @var DeletedTestHelpersTestClock|Error|null $result */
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
            responses: [200 => DeletedTestHelpersTestClock::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByTestClock(
        TestClockPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): TestHelpersTestClock|Error|null {
        /** @var TestHelpersTestClock|Error|null $result */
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
            responses: [200 => TestHelpersTestClock::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
