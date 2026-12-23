<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    DeletedWebhookEndpoint, Error, GetWebhookEndpointsResponse200, PostWebhookEndpointsBody,
    PostWebhookEndpointsWebhookEndpointBody, WebhookEndpoint
};
use \StripeSDK\Path\WebhookEndpointPath;
use \StripeSDK\Query\{EndingBeforeExpandLimitStartingAfterQuery0407303d, ExpandQuery};

final class V1WebhookEndpointsApi extends StripeSDK
{
    public static function get(
        ?EndingBeforeExpandLimitStartingAfterQuery0407303d $query = null,
        ?Connector $connector = null,
    ): GetWebhookEndpointsResponse200|Error|null {
        /** @var GetWebhookEndpointsResponse200|Error|null $result */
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
            responses: [200 => GetWebhookEndpointsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostWebhookEndpointsBody $body,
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
        WebhookEndpointPath $path,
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
        WebhookEndpointPath $path,
        ?ExpandQuery $query = null,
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
        WebhookEndpointPath $path,
        PostWebhookEndpointsWebhookEndpointBody|null $body = null,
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
