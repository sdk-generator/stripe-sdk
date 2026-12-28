<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\ApplicationFees\ById;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{ApplicationFee, Error};
use \StripeSDK\DTOs\V1\ApplicationFees\ById\Refund\Post;
use \StripeSDK\Path\V1\ApplicationFees\ById\Refund;

final class RefundApi extends StripeSDK
{
    public static function postById(
        Refund $path,
        Post|null $body = null,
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
