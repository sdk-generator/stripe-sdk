<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    Error, GetThreeDSecureAuthenticationsResponse200, PostThreeDSecureAuthenticationsBody, ThreeDSecureAuthentication
};
use \StripeSDK\Path\AuthenticationPath;
use \StripeSDK\Query\{ExpandQuery, GetThreeDSecureAuthenticationsQuery};

final class V1ThreeDSecureAuthenticationsApi extends StripeSDK
{
    public static function get(
        ?GetThreeDSecureAuthenticationsQuery $query = null,
        ?Connector $connector = null,
    ): GetThreeDSecureAuthenticationsResponse200|Error|null {
        /** @var GetThreeDSecureAuthenticationsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/three_d_secure/authentications',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetThreeDSecureAuthenticationsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostThreeDSecureAuthenticationsBody $body,
        ?Connector $connector = null,
    ): ThreeDSecureAuthentication|Error|null {
        /** @var ThreeDSecureAuthentication|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/three_d_secure/authentications',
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
            responses: [200 => ThreeDSecureAuthentication::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getByAuthentication(
        AuthenticationPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): ThreeDSecureAuthentication|Error|null {
        /** @var ThreeDSecureAuthentication|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/three_d_secure/authentications/{authentication}',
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
            responses: [200 => ThreeDSecureAuthentication::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
