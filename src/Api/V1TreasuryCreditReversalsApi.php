<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Treasury\CreditReversal;
use \StripeSDK\DTOs\V1\Treasury\CreditReversals\Post;
use \StripeSDK\DTOs\V1\Treasury\CreditReversals\Get\Response200;
use \StripeSDK\Path\CreditReversalPath;
use \StripeSDK\Query\{ExpandQuery, GetTreasuryCreditReversalsQuery};

final class V1TreasuryCreditReversalsApi extends StripeSDK
{
    public static function get(
        GetTreasuryCreditReversalsQuery $query,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/treasury/credit_reversals',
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

    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): CreditReversal|Error|null {
        /** @var CreditReversal|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/treasury/credit_reversals',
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
            responses: [200 => CreditReversal::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByCreditReversal(
        CreditReversalPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): CreditReversal|Error|null {
        /** @var CreditReversal|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/treasury/credit_reversals/{credit_reversal}',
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
            responses: [200 => CreditReversal::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
