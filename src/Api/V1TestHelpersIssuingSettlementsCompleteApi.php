<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, IssuingSettlement, PostTestHelpersIssuingSettlementsSettlementCompleteBody};
use \StripeSDK\Path\SettlementPath0f1fffd0;

final class V1TestHelpersIssuingSettlementsCompleteApi extends StripeSDK
{
    public static function postBySettlement(
        SettlementPath0f1fffd0 $path,
        PostTestHelpersIssuingSettlementsSettlementCompleteBody|null $body = null,
        ?Connector $connector = null,
    ): IssuingSettlement|Error|null {
        /** @var IssuingSettlement|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/test_helpers/issuing/settlements/{settlement}/complete',
            path: $path,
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
            responses: [200 => IssuingSettlement::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
