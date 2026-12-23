<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Identity\VerificationReport;
use \StripeSDK\DTOs\V1\Identity\VerificationReports\Get\Response200;
use \StripeSDK\Path\ReportPath;
use \StripeSDK\Query\{ExpandQuery, GetIdentityVerificationReportsQuery};

final class V1IdentityVerificationReportsApi extends StripeSDK
{
    public static function get(
        ?GetIdentityVerificationReportsQuery $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/identity/verification_reports',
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

    public static function getByReport(
        ReportPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): VerificationReport|Error|null {
        /** @var VerificationReport|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/identity/verification_reports/{report}',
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
            responses: [200 => VerificationReport::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
