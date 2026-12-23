<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetPaymentRecordsResponse200, PaymentRecord};
use \StripeSDK\Path\IdPath88cfcd1d;
use \StripeSDK\Query\{ExpandQuery, GetPaymentRecordsQuery};

final class V1PaymentRecordsApi extends StripeSDK
{
    public static function get(
        ?GetPaymentRecordsQuery $query = null,
        ?Connector $connector = null,
    ): GetPaymentRecordsResponse200|Error|null {
        /** @var GetPaymentRecordsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/payment_records',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetPaymentRecordsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getById(
        IdPath88cfcd1d $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): PaymentRecord|Error|null {
        /** @var PaymentRecord|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/payment_records/{id}',
            path: $path,
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => PaymentRecord::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
