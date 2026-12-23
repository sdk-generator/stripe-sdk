<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Billing\CreditBalanceSummary;
use \StripeSDK\Query\GetBillingCreditBalanceSummaryQuery;

final class V1BillingCreditBalanceSummaryApi extends StripeSDK
{
    public static function get(
        GetBillingCreditBalanceSummaryQuery $query,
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
