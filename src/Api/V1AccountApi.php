<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Account, Error};
use \StripeSDK\Query\ExpandQuery;

final class V1AccountApi extends StripeSDK
{
    public static function get(
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): Account|Error|null {
        /** @var Account|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/account',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => Account::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
