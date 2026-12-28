<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Treasury;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Treasury\ReceivedCredit;
use \StripeSDK\DTOs\V1\Treasury\ReceivedCredits\Get\Response200;
use \StripeSDK\Path\V1\Treasury\ReceivedCredits\ById;
use \StripeSDK\Query\V1\Treasury\ReceivedCredits\Get;
use \StripeSDK\Query\V1\Treasury\ReceivedCredits\ById\Get as ByIdGet;

final class ReceivedCreditsApi extends StripeSDK
{
    public static function get(
        Get $query,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/treasury/received_credits',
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
    ): ReceivedCredit|Error|null {
        /** @var ReceivedCredit|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/treasury/received_credits/{id}',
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
            responses: [200 => ReceivedCredit::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
