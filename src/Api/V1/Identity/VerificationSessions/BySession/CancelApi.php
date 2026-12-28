<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Identity\VerificationSessions\BySession;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Identity\VerificationSession;
use \StripeSDK\DTOs\V1\Identity\VerificationSessions\BySession\Cancel\Post;
use \StripeSDK\Path\V1\Identity\VerificationSessions\BySession\Cancel;

final class CancelApi extends StripeSDK
{
    public static function postBySession(
        Cancel $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): VerificationSession|Error|null {
        /** @var VerificationSession|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/identity/verification_sessions/{session}/cancel',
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
