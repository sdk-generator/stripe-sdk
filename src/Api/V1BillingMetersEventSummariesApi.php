<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetBillingMetersIdEventSummariesResponse200};
use \StripeSDK\Path\IdPath2ea17097;
use \StripeSDK\Query\GetBillingMetersIdEventSummariesQuery;

final class V1BillingMetersEventSummariesApi extends StripeSDK
{
    public static function getById(
        IdPath2ea17097 $path,
        GetBillingMetersIdEventSummariesQuery $query,
        ?Connector $connector = null,
    ): GetBillingMetersIdEventSummariesResponse200|Error|null {
        /** @var GetBillingMetersIdEventSummariesResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/billing/meters/{id}/event_summaries',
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
            responses: [200 => GetBillingMetersIdEventSummariesResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
