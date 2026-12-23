<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{BillingAlert, Error, GetBillingAlertsResponse200, PostBillingAlertsBody};
use \StripeSDK\Path\IdPathb7a765a9;
use \StripeSDK\Query\{ExpandQuery, GetBillingAlertsQuery};

final class V1BillingAlertsApi extends StripeSDK
{
    public static function get(
        ?GetBillingAlertsQuery $query = null,
        ?Connector $connector = null,
    ): GetBillingAlertsResponse200|Error|null {
        /** @var GetBillingAlertsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/billing/alerts',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetBillingAlertsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostBillingAlertsBody $body,
        ?Connector $connector = null,
    ): BillingAlert|Error|null {
        /** @var BillingAlert|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/billing/alerts',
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
            responses: [200 => BillingAlert::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getById(
        IdPathb7a765a9 $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): BillingAlert|Error|null {
        /** @var BillingAlert|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/billing/alerts/{id}',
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
            responses: [200 => BillingAlert::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
