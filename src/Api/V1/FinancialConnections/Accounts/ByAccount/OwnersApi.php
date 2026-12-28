<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\FinancialConnections\Accounts\ByAccount;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\V1\FinancialConnections\Accounts\ByAccount\Owners\Get\Response200;
use \StripeSDK\Path\V1\FinancialConnections\Accounts\ByAccount\Owners;
use \StripeSDK\Query\V1\FinancialConnections\Accounts\ByAccount\Owners\Get;

final class OwnersApi extends StripeSDK
{
    public static function getByAccount(
        Owners $path,
        Get $query,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/financial_connections/accounts/{account}/owners',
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
