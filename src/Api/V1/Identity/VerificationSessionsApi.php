<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Identity;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Identity\VerificationSession;
use \StripeSDK\DTOs\V1\Identity\VerificationSessions\Post;
use \StripeSDK\DTOs\V1\Identity\VerificationSessions\BySession\Post as BySessionPost;
use \StripeSDK\DTOs\V1\Identity\VerificationSessions\Get\Response200;
use \StripeSDK\Path\V1\Identity\VerificationSessions\BySession;
use \StripeSDK\Query\V1\Identity\VerificationSessions\Get;
use \StripeSDK\Query\V1\Identity\VerificationSessions\BySession\Get as BySessionGet;

final class VerificationSessionsApi extends StripeSDK
{
    public static function get(
        ?Get $query = null,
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
        BySession $path,
        ?BySessionGet $query = null,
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
        BySession $path,
        BySessionPost|null $body = null,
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
