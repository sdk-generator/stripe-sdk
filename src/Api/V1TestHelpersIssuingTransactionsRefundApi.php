<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, IssuingTransaction, PostTestHelpersIssuingTransactionsTransactionRefundBody};
use \StripeSDK\Path\TransactionPath;

final class V1TestHelpersIssuingTransactionsRefundApi extends StripeSDK
{
    public static function postByTransaction(
        TransactionPath $path,
        PostTestHelpersIssuingTransactionsTransactionRefundBody|null $body = null,
        ?Connector $connector = null,
    ): IssuingTransaction|Error|null {
        /** @var IssuingTransaction|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/test_helpers/issuing/transactions/{transaction}/refund',
            path: $path,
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
            responses: [200 => IssuingTransaction::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
