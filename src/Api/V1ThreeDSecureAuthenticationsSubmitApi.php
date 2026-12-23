<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, PostThreeDSecureAuthenticationsAuthenticationSubmitBody, ThreeDSecureAuthentication};
use \StripeSDK\Path\AuthenticationPath;

final class V1ThreeDSecureAuthenticationsSubmitApi extends StripeSDK
{
    public static function postByAuthentication(
        AuthenticationPath $path,
        PostThreeDSecureAuthenticationsAuthenticationSubmitBody|null $body = null,
        ?Connector $connector = null,
    ): ThreeDSecureAuthentication|Error|null {
        /** @var ThreeDSecureAuthentication|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/three_d_secure/authentications/{authentication}/submit',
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
            responses: [200 => ThreeDSecureAuthentication::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
