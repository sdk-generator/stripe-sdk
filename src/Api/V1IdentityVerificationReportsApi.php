<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetIdentityVerificationReportsResponse200, IdentityVerificationReport};
use \StripeSDK\Path\ReportPath;
use \StripeSDK\Query\{ExpandQuery, GetIdentityVerificationReportsQuery};

final class V1IdentityVerificationReportsApi extends StripeSDK
{
    public static function get(
        ?GetIdentityVerificationReportsQuery $query = null,
        ?Connector $connector = null,
    ): GetIdentityVerificationReportsResponse200|Error|null {
        /** @var GetIdentityVerificationReportsResponse200|Error|null $result */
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
            responses: [200 => GetIdentityVerificationReportsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByReport(
        ReportPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): IdentityVerificationReport|Error|null {
        /** @var IdentityVerificationReport|Error|null $result */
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
            responses: [200 => IdentityVerificationReport::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
