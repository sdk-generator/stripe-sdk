<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    Error, GetIdentityVerificationSessionsResponse200, IdentityVerificationSession,
    PostIdentityVerificationSessionsBody, PostIdentityVerificationSessionsSessionBody
};
use \StripeSDK\Path\SessionPath1ca558d2;
use \StripeSDK\Query\{ExpandQuery, GetIdentityVerificationSessionsQuery};

final class V1IdentityVerificationSessionsApi extends StripeSDK
{
    public static function get(
        ?GetIdentityVerificationSessionsQuery $query = null,
        ?Connector $connector = null,
    ): GetIdentityVerificationSessionsResponse200|Error|null {
        /** @var GetIdentityVerificationSessionsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/identity/verification_sessions',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetIdentityVerificationSessionsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        PostIdentityVerificationSessionsBody|null $body = null,
        ?Connector $connector = null,
    ): IdentityVerificationSession|Error|null {
        /** @var IdentityVerificationSession|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/identity/verification_sessions',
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
            responses: [200 => IdentityVerificationSession::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getBySession(
        SessionPath1ca558d2 $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): IdentityVerificationSession|Error|null {
        /** @var IdentityVerificationSession|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/identity/verification_sessions/{session}',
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
            responses: [200 => IdentityVerificationSession::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postBySession(
        SessionPath1ca558d2 $path,
        PostIdentityVerificationSessionsSessionBody|null $body = null,
        ?Connector $connector = null,
    ): IdentityVerificationSession|Error|null {
        /** @var IdentityVerificationSession|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/identity/verification_sessions/{session}',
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
            responses: [200 => IdentityVerificationSession::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
