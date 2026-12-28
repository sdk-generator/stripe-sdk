<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Treasury;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Treasury\ReceivedDebit;
use \StripeSDK\DTOs\V1\Treasury\ReceivedDebits\Get\Response200;
use \StripeSDK\Path\V1\Treasury\ReceivedDebits\ById;
use \StripeSDK\Query\V1\Treasury\ReceivedDebits\Get;
use \StripeSDK\Query\V1\Treasury\ReceivedDebits\ById\Get as ByIdGet;

final class ReceivedDebitsApi extends StripeSDK
{
    public static function get(
        Get $query,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/treasury/received_debits',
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
    ): ReceivedDebit|Error|null {
        /** @var ReceivedDebit|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/treasury/received_debits/{id}',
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
            responses: [200 => ReceivedDebit::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
