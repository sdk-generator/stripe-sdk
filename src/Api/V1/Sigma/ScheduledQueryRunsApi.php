<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Sigma;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, ScheduledQueryRun};
use \StripeSDK\DTOs\V1\Sigma\ScheduledQueryRuns\Get\Response200;
use \StripeSDK\Path\V1\Sigma\ScheduledQueryRuns\ByScheduledQueryRun;
use \StripeSDK\Query\V1\Sigma\ScheduledQueryRuns\Get;
use \StripeSDK\Query\V1\Sigma\ScheduledQueryRuns\ByScheduledQueryRun\Get as ByScheduledQueryRunGet;

final class ScheduledQueryRunsApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/sigma/scheduled_query_runs',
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

    public static function getByScheduledQueryRun(
        ByScheduledQueryRun $path,
        ?ByScheduledQueryRunGet $query = null,
        ?Connector $connector = null,
    ): ScheduledQueryRun|Error|null {
        /** @var ScheduledQueryRun|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/sigma/scheduled_query_runs/{scheduled_query_run}',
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
            responses: [200 => ScheduledQueryRun::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
