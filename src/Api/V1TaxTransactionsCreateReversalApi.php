<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, PostTaxTransactionsCreateReversalBody, TaxTransaction};

final class V1TaxTransactionsCreateReversalApi extends StripeSDK
{
    public static function post(
        PostTaxTransactionsCreateReversalBody $body,
        ?Connector $connector = null,
    ): TaxTransaction|Error|null {
        /** @var TaxTransaction|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/tax/transactions/create_reversal',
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
            responses: [200 => TaxTransaction::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
