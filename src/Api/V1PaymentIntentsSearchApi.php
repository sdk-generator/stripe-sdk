<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetPaymentIntentsSearchResponse200};
use \StripeSDK\Query\GetPaymentIntentsSearchQuery;

final class V1PaymentIntentsSearchApi extends StripeSDK
{
    public static function get(
        GetPaymentIntentsSearchQuery $query,
        ?Connector $connector = null,
    ): GetPaymentIntentsSearchResponse200|Error|null {
        /** @var GetPaymentIntentsSearchResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/payment_intents/search',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetPaymentIntentsSearchResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
