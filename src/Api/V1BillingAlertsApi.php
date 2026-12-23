<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Billing\Alert;
use \StripeSDK\DTOs\V1\Billing\Alerts\Post;
use \StripeSDK\DTOs\V1\Billing\Alerts\Get\Response200;
use \StripeSDK\Path\IdPathb7a765a9;
use \StripeSDK\Query\{ExpandQuery, GetBillingAlertsQuery};

final class V1BillingAlertsApi extends StripeSDK
{
    public static function get(
        ?GetBillingAlertsQuery $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): Alert|Error|null {
        /** @var Alert|Error|null $result */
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
            responses: [200 => Alert::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getById(
        IdPathb7a765a9 $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): Alert|Error|null {
        /** @var Alert|Error|null $result */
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
            responses: [200 => Alert::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
