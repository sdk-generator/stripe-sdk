<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Reporting;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Request\UriParams;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Reporting\ReportType;
use \StripeSDK\DTOs\V1\Reporting\ReportTypes\Get\Response200;
use \StripeSDK\Query\V1\Reporting\ReportTypes\Get;
use \StripeSDK\Query\V1\Reporting\ReportTypes\ByReportType\Get as ByReportTypeGet;

final class ReportTypesApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByReportType(
        string $report_type,
        ?ByReportTypeGet $query = null,
        ?Connector $connector = null,
    ): ReportType|Error|null {
        /** @var ReportType|Error|null $result */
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
            responses: [200 => ReportType::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
