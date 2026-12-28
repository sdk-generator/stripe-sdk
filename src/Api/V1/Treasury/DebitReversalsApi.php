<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Treasury;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Treasury\DebitReversal;
use \StripeSDK\DTOs\V1\Treasury\DebitReversals\Post;
use \StripeSDK\DTOs\V1\Treasury\DebitReversals\Get\Response200;
use \StripeSDK\Path\V1\Treasury\DebitReversals\ByDebitReversal;
use \StripeSDK\Query\V1\Treasury\DebitReversals\Get;
use \StripeSDK\Query\V1\Treasury\DebitReversals\ByDebitReversal\Get as ByDebitReversalGet;

final class DebitReversalsApi extends StripeSDK
{
    public static function get(
        Get $query,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/treasury/debit_reversals',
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
    ): DebitReversal|Error|null {
        /** @var DebitReversal|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/treasury/debit_reversals',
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
            responses: [200 => DebitReversal::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByDebitReversal(
        ByDebitReversal $path,
        ?ByDebitReversalGet $query = null,
        ?Connector $connector = null,
    ): DebitReversal|Error|null {
        /** @var DebitReversal|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/treasury/debit_reversals/{debit_reversal}',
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
            responses: [200 => DebitReversal::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
