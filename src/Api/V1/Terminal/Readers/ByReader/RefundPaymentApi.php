<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Terminal\Readers\ByReader;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Terminal\Reader;
use \StripeSDK\DTOs\V1\Terminal\Readers\ByReader\RefundPayment\Post;
use \StripeSDK\Path\V1\Terminal\Readers\ByReader\RefundPayment;

final class RefundPaymentApi extends StripeSDK
{
    public static function postByReader(
        RefundPayment $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): Reader|Error|null {
        /** @var Reader|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/terminal/readers/{reader}/refund_payment',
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
            responses: [200 => Reader::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
