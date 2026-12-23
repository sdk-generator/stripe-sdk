<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, PaymentAttemptRecord};
use \StripeSDK\DTOs\V1\PaymentAttemptRecords\Get\Response200;
use \StripeSDK\Path\IdPathacd74ebc;
use \StripeSDK\Query\{ExpandQuery, GetPaymentAttemptRecordsQuery};

final class V1PaymentAttemptRecordsApi extends StripeSDK
{
    public static function get(
        GetPaymentAttemptRecordsQuery $query,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/payment_attempt_records',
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
        IdPathacd74ebc $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): PaymentAttemptRecord|Error|null {
        /** @var PaymentAttemptRecord|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/payment_attempt_records/{id}',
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
            responses: [200 => PaymentAttemptRecord::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
