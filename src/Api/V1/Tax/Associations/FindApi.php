<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Tax\Associations;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Tax\Association;
use \StripeSDK\Query\V1\Tax\Associations\Find\Get;

final class FindApi extends StripeSDK
{
    public static function get(
        Get $query,
        ?Connector $connector = null,
    ): Association|Error|null {
        /** @var Association|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/tax/associations/find',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => Association::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
