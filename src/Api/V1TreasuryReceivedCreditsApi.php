<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Treasury\ReceivedCredit;
use \StripeSDK\DTOs\V1\Treasury\ReceivedCredits\Get\Response200;
use \StripeSDK\Path\IdPathb7a765a9;
use \StripeSDK\Query\{ExpandQuery, GetTreasuryReceivedCreditsQuery};

final class V1TreasuryReceivedCreditsApi extends StripeSDK
{
    public static function get(
        GetTreasuryReceivedCreditsQuery $query,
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
        IdPathb7a765a9 $path,
        ?ExpandQuery $query = null,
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
