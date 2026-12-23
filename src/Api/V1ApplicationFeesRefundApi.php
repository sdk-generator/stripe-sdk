<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{ApplicationFee, Error, PostApplicationFeesIdRefundBody};
use \StripeSDK\Path\IdPathb7a765a9;

final class V1ApplicationFeesRefundApi extends StripeSDK
{
    public static function postById(
        IdPathb7a765a9 $path,
        PostApplicationFeesIdRefundBody|null $body = null,
        ?Connector $connector = null,
    ): ApplicationFee|Error|null {
        /** @var ApplicationFee|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/application_fees/{id}/refund',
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
            responses: [200 => ApplicationFee::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
