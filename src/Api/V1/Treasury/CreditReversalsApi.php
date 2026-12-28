<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Treasury;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Treasury\CreditReversal;
use \StripeSDK\DTOs\V1\Treasury\CreditReversals\Post;
use \StripeSDK\DTOs\V1\Treasury\CreditReversals\Get\Response200;
use \StripeSDK\Path\V1\Treasury\CreditReversals\ByCreditReversal;
use \StripeSDK\Query\V1\Treasury\CreditReversals\Get;
use \StripeSDK\Query\V1\Treasury\CreditReversals\ByCreditReversal\Get as ByCreditReversalGet;

final class CreditReversalsApi extends StripeSDK
{
    public static function get(
        Get $query,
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
        ByCreditReversal $path,
        ?ByCreditReversalGet $query = null,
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
