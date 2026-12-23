<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, PostTestHelpersTreasuryReceivedCreditsBody, TreasuryReceivedCredit};

final class V1TestHelpersTreasuryReceivedCreditsApi extends StripeSDK
{
    public static function post(
        PostTestHelpersTreasuryReceivedCreditsBody $body,
        ?Connector $connector = null,
    ): TreasuryReceivedCredit|Error|null {
        /** @var TreasuryReceivedCredit|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/test_helpers/treasury/received_credits',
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
            responses: [200 => TreasuryReceivedCredit::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
