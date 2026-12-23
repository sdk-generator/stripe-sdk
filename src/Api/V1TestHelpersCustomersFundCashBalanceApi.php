<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{CustomerCashBalanceTransaction, Error, PostTestHelpersCustomersCustomerFundCashBalanceBody};
use \StripeSDK\Path\CustomerPath;

final class V1TestHelpersCustomersFundCashBalanceApi extends StripeSDK
{
    public static function postByCustomer(
        CustomerPath $path,
        PostTestHelpersCustomersCustomerFundCashBalanceBody $body,
        ?Connector $connector = null,
    ): CustomerCashBalanceTransaction|Error|null {
        /** @var CustomerCashBalanceTransaction|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/test_helpers/customers/{customer}/fund_cash_balance',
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
            responses: [200 => CustomerCashBalanceTransaction::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
