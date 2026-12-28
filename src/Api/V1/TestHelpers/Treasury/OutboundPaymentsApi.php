<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\TestHelpers\Treasury;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Treasury\OutboundPayment;
use \StripeSDK\DTOs\V1\TestHelpers\Treasury\OutboundPayments\ById\Post;
use \StripeSDK\Path\V1\TestHelpers\Treasury\OutboundPayments\ById;

final class OutboundPaymentsApi extends StripeSDK
{
    public static function postById(
        ById $path,
        Post $body,
        ?Connector $connector = null,
    ): OutboundPayment|Error|null {
        /** @var OutboundPayment|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/test_helpers/treasury/outbound_payments/{id}',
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
