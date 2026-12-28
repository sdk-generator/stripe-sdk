<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{DeletedWebhookEndpoint, Error, WebhookEndpoint};
use \StripeSDK\DTOs\V1\WebhookEndpoints\Post;
use \StripeSDK\DTOs\V1\WebhookEndpoints\ByWebhookEndpoint\Post as ByWebhookEndpointPost;
use \StripeSDK\DTOs\V1\WebhookEndpoints\Get\Response200;
use \StripeSDK\Path\V1\WebhookEndpoints\ByWebhookEndpoint;
use \StripeSDK\Query\V1\WebhookEndpoints\Get;
use \StripeSDK\Query\V1\WebhookEndpoints\ByWebhookEndpoint\Get as ByWebhookEndpointGet;

final class WebhookEndpointsApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/webhook_endpoints',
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
    ): WebhookEndpoint|Error|null {
        /** @var WebhookEndpoint|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/webhook_endpoints',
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
            responses: [200 => WebhookEndpoint::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function deleteByWebhookEndpoint(
        ByWebhookEndpoint $path,
        ?Connector $connector = null,
    ): DeletedWebhookEndpoint|Error|null {
        /** @var DeletedWebhookEndpoint|Error|null $result */
        $result = self::call(
            method: Methods::DELETE,
            uri: '/v1/webhook_endpoints/{webhook_endpoint}',
            path: $path,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => DeletedWebhookEndpoint::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByWebhookEndpoint(
        ByWebhookEndpoint $path,
        ?ByWebhookEndpointGet $query = null,
        ?Connector $connector = null,
    ): WebhookEndpoint|Error|null {
        /** @var WebhookEndpoint|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/webhook_endpoints/{webhook_endpoint}',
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
            responses: [200 => WebhookEndpoint::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByWebhookEndpoint(
        ByWebhookEndpoint $path,
        ByWebhookEndpointPost|null $body = null,
        ?Connector $connector = null,
    ): WebhookEndpoint|Error|null {
        /** @var WebhookEndpoint|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/webhook_endpoints/{webhook_endpoint}',
            path: $path,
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
            responses: [200 => WebhookEndpoint::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
