<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\TestHelpers\Customers\ByCustomer;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{CustomerCashBalanceTransaction, Error};
use \StripeSDK\DTOs\V1\TestHelpers\Customers\ByCustomer\FundCashBalance\Post;
use \StripeSDK\Path\V1\TestHelpers\Customers\ByCustomer\FundCashBalance;

final class FundCashBalanceApi extends StripeSDK
{
    public static function postByCustomer(
        FundCashBalance $path,
        Post $body,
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
