<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\TestHelpers;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\DeletedTestHelpers\TestClock as DeletedTestHelpersTestClock;
use \StripeSDK\DTOs\TestHelpers\TestClock;
use \StripeSDK\DTOs\V1\TestHelpers\TestClocks\Post;
use \StripeSDK\DTOs\V1\TestHelpers\TestClocks\Get\Response200;
use \StripeSDK\Path\V1\TestHelpers\TestClocks\ByTestClock;
use \StripeSDK\Query\V1\TestHelpers\TestClocks\Get;
use \StripeSDK\Query\V1\TestHelpers\TestClocks\ByTestClock\Get as ByTestClockGet;

final class TestClocksApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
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
        ByTestClock $path,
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
        ByTestClock $path,
        ?ByTestClockGet $query = null,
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
