<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Payouts\ByPayout;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, Payout};
use \StripeSDK\DTOs\V1\Payouts\ByPayout\Cancel\Post;
use \StripeSDK\Path\V1\Payouts\ByPayout\Cancel;

final class CancelApi extends StripeSDK
{
    public static function postByPayout(
        Cancel $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): Payout|Error|null {
        /** @var Payout|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/payouts/{payout}/cancel',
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
