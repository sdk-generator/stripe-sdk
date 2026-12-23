<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Reporting\ReportRun;
use \StripeSDK\DTOs\V1\Reporting\ReportRuns\Post;
use \StripeSDK\DTOs\V1\Reporting\ReportRuns\Get\Response200;
use \StripeSDK\Path\ReportRunPath;
use \StripeSDK\Query\{ExpandQuery, GetReportingReportRunsQuery};

final class V1ReportingReportRunsApi extends StripeSDK
{
    public static function get(
        ?GetReportingReportRunsQuery $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/reporting/report_runs',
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
    ): ReportRun|Error|null {
        /** @var ReportRun|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/reporting/report_runs',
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
            responses: [200 => ReportRun::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByReportRun(
        ReportRunPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): ReportRun|Error|null {
        /** @var ReportRun|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/reporting/report_runs/{report_run}',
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
            responses: [200 => ReportRun::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
