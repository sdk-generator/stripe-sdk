<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, PaymentRecord};
use \StripeSDK\DTOs\V1\PaymentRecords\Get\Response200;
use \StripeSDK\Path\V1\PaymentRecords\ById;
use \StripeSDK\Query\V1\PaymentRecords\Get;
use \StripeSDK\Query\V1\PaymentRecords\ById\Get as ByIdGet;

final class PaymentRecordsApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getById(
        ById $path,
        ?ByIdGet $query = null,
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
