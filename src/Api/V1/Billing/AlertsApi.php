<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Billing;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Billing\Alert;
use \StripeSDK\DTOs\V1\Billing\Alerts\Post;
use \StripeSDK\DTOs\V1\Billing\Alerts\Get\Response200;
use \StripeSDK\Path\V1\Billing\Alerts\ById;
use \StripeSDK\Query\V1\Billing\Alerts\Get;
use \StripeSDK\Query\V1\Billing\Alerts\ById\Get as ByIdGet;

final class AlertsApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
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
        ById $path,
        ?ByIdGet $query = null,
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
