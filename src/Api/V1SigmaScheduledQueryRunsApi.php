<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetSigmaScheduledQueryRunsResponse200, ScheduledQueryRun};
use \StripeSDK\Path\ScheduledQueryRunPath;
use \StripeSDK\Query\{EndingBeforeExpandLimitStartingAfterQuery0407303d, ExpandQuery};

final class V1SigmaScheduledQueryRunsApi extends StripeSDK
{
    public static function get(
        ?EndingBeforeExpandLimitStartingAfterQuery0407303d $query = null,
        ?Connector $connector = null,
    ): GetSigmaScheduledQueryRunsResponse200|Error|null {
        /** @var GetSigmaScheduledQueryRunsResponse200|Error|null $result */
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
            responses: [200 => GetSigmaScheduledQueryRunsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByScheduledQueryRun(
        ScheduledQueryRunPath $path,
        ?ExpandQuery $query = null,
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
