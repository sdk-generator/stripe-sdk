<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Reporting;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Reporting\ReportRun;
use \StripeSDK\DTOs\V1\Reporting\ReportRuns\Post;
use \StripeSDK\DTOs\V1\Reporting\ReportRuns\Get\Response200;
use \StripeSDK\Path\V1\Reporting\ReportRuns\ByReportRun;
use \StripeSDK\Query\V1\Reporting\ReportRuns\Get;
use \StripeSDK\Query\V1\Reporting\ReportRuns\ByReportRun\Get as ByReportRunGet;

final class ReportRunsApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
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
        ByReportRun $path,
        ?ByReportRunGet $query = null,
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
