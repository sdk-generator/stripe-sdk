<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, IssuingAuthorization, PostTestHelpersIssuingAuthorizationsAuthorizationCaptureBody};
use \StripeSDK\Path\AuthorizationPath;

final class V1TestHelpersIssuingAuthorizationsCaptureApi extends StripeSDK
{
    public static function postByAuthorization(
        AuthorizationPath $path,
        PostTestHelpersIssuingAuthorizationsAuthorizationCaptureBody|null $body = null,
        ?Connector $connector = null,
    ): IssuingAuthorization|Error|null {
        /** @var IssuingAuthorization|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/test_helpers/issuing/authorizations/{authorization}/capture',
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
            responses: [200 => IssuingAuthorization::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
