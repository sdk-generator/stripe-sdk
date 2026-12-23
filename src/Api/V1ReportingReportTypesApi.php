<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetReportingReportTypesResponse200, ReportingReportType};
use \StripeSDK\Query\ExpandQuery;

final class V1ReportingReportTypesApi extends StripeSDK
{
    public static function get(
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): GetReportingReportTypesResponse200|Error|null {
        /** @var GetReportingReportTypesResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/reporting/report_types',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetReportingReportTypesResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByReportType(
        string $report_type,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): ReportingReportType|Error|null {
        /** @var ReportingReportType|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/reporting/report_types/{report_type}',
            path: new UriParams(['report_type' => $report_type]),
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => ReportingReportType::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
