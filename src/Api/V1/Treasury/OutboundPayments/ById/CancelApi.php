<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Treasury\OutboundPayments\ById;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Treasury\OutboundPayment;
use \StripeSDK\DTOs\V1\Treasury\OutboundPayments\ById\Cancel\Post;
use \StripeSDK\Path\V1\Treasury\OutboundPayments\ById\Cancel;

final class CancelApi extends StripeSDK
{
    public static function postById(
        Cancel $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): OutboundPayment|Error|null {
        /** @var OutboundPayment|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/treasury/outbound_payments/{id}/cancel',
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
            responses: [200 => OutboundPayment::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
