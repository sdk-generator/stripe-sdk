<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetTreasuryDebitReversalsResponse200, PostTreasuryDebitReversalsBody, TreasuryDebitReversal};
use \StripeSDK\Path\DebitReversalPath;
use \StripeSDK\Query\{ExpandQuery, GetTreasuryDebitReversalsQuery};

final class V1TreasuryDebitReversalsApi extends StripeSDK
{
    public static function get(
        GetTreasuryDebitReversalsQuery $query,
        ?Connector $connector = null,
    ): GetTreasuryDebitReversalsResponse200|Error|null {
        /** @var GetTreasuryDebitReversalsResponse200|Error|null $result */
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
            responses: [200 => GetTreasuryDebitReversalsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostTreasuryDebitReversalsBody $body,
        ?Connector $connector = null,
    ): TreasuryDebitReversal|Error|null {
        /** @var TreasuryDebitReversal|Error|null $result */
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
            responses: [200 => TreasuryDebitReversal::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByDebitReversal(
        DebitReversalPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): TreasuryDebitReversal|Error|null {
        /** @var TreasuryDebitReversal|Error|null $result */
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
            responses: [200 => TreasuryDebitReversal::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
