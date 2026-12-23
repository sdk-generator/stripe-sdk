<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, IdentityVerificationSession, PostIdentityVerificationSessionsSessionRedactBody};
use \StripeSDK\Path\SessionPath1ca558d2;

final class V1IdentityVerificationSessionsRedactApi extends StripeSDK
{
    public static function postBySession(
        SessionPath1ca558d2 $path,
        PostIdentityVerificationSessionsSessionRedactBody|null $body = null,
        ?Connector $connector = null,
    ): IdentityVerificationSession|Error|null {
        /** @var IdentityVerificationSession|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/identity/verification_sessions/{session}/redact',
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
