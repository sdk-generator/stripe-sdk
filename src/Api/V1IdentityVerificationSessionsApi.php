<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Identity\VerificationSession;
use \StripeSDK\DTOs\V1\Identity\VerificationSessions\Post;
use \StripeSDK\DTOs\V1\Identity\VerificationSessions\BySession\Post as Post2;
use \StripeSDK\DTOs\V1\Identity\VerificationSessions\Get\Response200;
use \StripeSDK\Path\SessionPath1ca558d2;
use \StripeSDK\Query\{ExpandQuery, GetIdentityVerificationSessionsQuery};

final class V1IdentityVerificationSessionsApi extends StripeSDK
{
    public static function get(
        ?GetIdentityVerificationSessionsQuery $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function post(
        Post|null $body = null,
        ?Connector $connector = null,
    ): VerificationSession|Error|null {
        /** @var VerificationSession|Error|null $result */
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
            responses: [200 => VerificationSession::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function getBySession(
        SessionPath1ca558d2 $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): VerificationSession|Error|null {
        /** @var VerificationSession|Error|null $result */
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
            responses: [200 => VerificationSession::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postBySession(
        SessionPath1ca558d2 $path,
        Post2|null $body = null,
        ?Connector $connector = null,
    ): VerificationSession|Error|null {
        /** @var VerificationSession|Error|null $result */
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
            responses: [200 => VerificationSession::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
