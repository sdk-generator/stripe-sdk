<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Billing\Meters\ById;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\V1\Billing\Meters\ById\EventSummaries\Get\Response200;
use \StripeSDK\Path\V1\Billing\Meters\ById\EventSummaries;
use \StripeSDK\Query\V1\Billing\Meters\ById\EventSummaries\Get;

final class EventSummariesApi extends StripeSDK
{
    public static function getById(
        EventSummaries $path,
        Get $query,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
