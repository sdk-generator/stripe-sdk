<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, IssuingAuthorization, PostTestHelpersIssuingAuthorizationsBody};

final class V1TestHelpersIssuingAuthorizationsApi extends StripeSDK
{
    public static function post(
        PostTestHelpersIssuingAuthorizationsBody $body,
        ?Connector $connector = null,
    ): IssuingAuthorization|Error|null {
        /** @var IssuingAuthorization|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/test_helpers/issuing/authorizations',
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
