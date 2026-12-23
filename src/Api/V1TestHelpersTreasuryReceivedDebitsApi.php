<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, PostTestHelpersTreasuryReceivedDebitsBody, TreasuryReceivedDebit};

final class V1TestHelpersTreasuryReceivedDebitsApi extends StripeSDK
{
    public static function post(
        PostTestHelpersTreasuryReceivedDebitsBody $body,
        ?Connector $connector = null,
    ): TreasuryReceivedDebit|Error|null {
        /** @var TreasuryReceivedDebit|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/test_helpers/treasury/received_debits',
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
            responses: [200 => TreasuryReceivedDebit::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
