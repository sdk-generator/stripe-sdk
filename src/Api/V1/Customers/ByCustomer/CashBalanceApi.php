<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Customers\ByCustomer;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{CashBalance as DTOsCashBalance, Error};
use \StripeSDK\DTOs\V1\Customers\ByCustomer\CashBalance\Post;
use \StripeSDK\Path\V1\Customers\ByCustomer\CashBalance;
use \StripeSDK\Query\V1\Customers\ByCustomer\CashBalance\Get;

final class CashBalanceApi extends StripeSDK
{
    public static function getByCustomer(
        CashBalance $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): DTOsCashBalance|Error|null {
        /** @var DTOsCashBalance|Error|null $result */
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
            responses: [200 => DTOsCashBalance::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByCustomer(
        CashBalance $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): DTOsCashBalance|Error|null {
        /** @var DTOsCashBalance|Error|null $result */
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
            responses: [200 => DTOsCashBalance::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
