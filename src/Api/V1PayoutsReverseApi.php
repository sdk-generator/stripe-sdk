<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, Payout, PostPayoutsPayoutReverseBody};
use \StripeSDK\Path\PayoutPath;

final class V1PayoutsReverseApi extends StripeSDK
{
    public static function postByPayout(
        PayoutPath $path,
        PostPayoutsPayoutReverseBody|null $body = null,
        ?Connector $connector = null,
    ): Payout|Error|null {
        /** @var Payout|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/payouts/{payout}/reverse',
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
            responses: [200 => Payout::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
