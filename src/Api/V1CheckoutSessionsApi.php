<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    CheckoutSession, Error, GetCheckoutSessionsResponse200, PostCheckoutSessionsBody, PostCheckoutSessionsSessionBody
};
use \StripeSDK\Path\{SessionPath1ca558d2, SessionPath7465e03c};
use \StripeSDK\Query\{ExpandQuery, GetCheckoutSessionsQuery};

final class V1CheckoutSessionsApi extends StripeSDK
{
    public static function get(
        ?GetCheckoutSessionsQuery $query = null,
        ?Connector $connector = null,
    ): GetCheckoutSessionsResponse200|Error|null {
        /** @var GetCheckoutSessionsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/checkout/sessions',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetCheckoutSessionsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostCheckoutSessionsBody|null $body = null,
        ?Connector $connector = null,
    ): CheckoutSession|Error|null {
        /** @var CheckoutSession|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/checkout/sessions',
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
            responses: [200 => CheckoutSession::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getBySession(
        SessionPath7465e03c $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): CheckoutSession|Error|null {
        /** @var CheckoutSession|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/checkout/sessions/{session}',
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
            responses: [200 => CheckoutSession::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postBySession(
        SessionPath1ca558d2 $path,
        PostCheckoutSessionsSessionBody|null $body = null,
        ?Connector $connector = null,
    ): CheckoutSession|Error|null {
        /** @var CheckoutSession|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/checkout/sessions/{session}',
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
            responses: [200 => CheckoutSession::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
