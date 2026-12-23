<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{CashBalance, Error, PostCustomersCustomerCashBalanceBody};
use \StripeSDK\Path\CustomerPath;
use \StripeSDK\Query\ExpandQuery;

final class V1CustomersCashBalanceApi extends StripeSDK
{
    public static function getByCustomer(
        CustomerPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): CashBalance|Error|null {
        /** @var CashBalance|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/customers/{customer}/cash_balance',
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
            responses: [200 => CashBalance::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByCustomer(
        CustomerPath $path,
        PostCustomersCustomerCashBalanceBody|null $body = null,
        ?Connector $connector = null,
    ): CashBalance|Error|null {
        /** @var CashBalance|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/customers/{customer}/cash_balance',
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
            responses: [200 => CashBalance::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
