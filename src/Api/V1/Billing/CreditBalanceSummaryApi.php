<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Billing;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Billing\CreditBalanceSummary;
use \StripeSDK\Query\V1\Billing\CreditBalanceSummary\Get;

final class CreditBalanceSummaryApi extends StripeSDK
{
    public static function get(
        Get $query,
        ?Connector $connector = null,
    ): CreditBalanceSummary|Error|null {
        /** @var CreditBalanceSummary|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/billing/credit_balance_summary',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => CreditBalanceSummary::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
