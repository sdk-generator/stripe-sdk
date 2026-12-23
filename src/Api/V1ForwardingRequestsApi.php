<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, ForwardingRequest, GetForwardingRequestsResponse200, PostForwardingRequestsBody};
use \StripeSDK\Path\IdPathb7a765a9;
use \StripeSDK\Query\{ExpandQuery, GetForwardingRequestsQuery};

final class V1ForwardingRequestsApi extends StripeSDK
{
    public static function get(
        ?GetForwardingRequestsQuery $query = null,
        ?Connector $connector = null,
    ): GetForwardingRequestsResponse200|Error|null {
        /** @var GetForwardingRequestsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/forwarding/requests',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetForwardingRequestsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostForwardingRequestsBody $body,
        ?Connector $connector = null,
    ): ForwardingRequest|Error|null {
        /** @var ForwardingRequest|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/forwarding/requests',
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
            responses: [200 => ForwardingRequest::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getById(
        IdPathb7a765a9 $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): ForwardingRequest|Error|null {
        /** @var ForwardingRequest|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/forwarding/requests/{id}',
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
            responses: [200 => ForwardingRequest::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
