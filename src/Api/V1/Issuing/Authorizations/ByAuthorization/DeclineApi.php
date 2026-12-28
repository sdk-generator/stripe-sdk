<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Issuing\Authorizations\ByAuthorization;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Issuing\Authorization;
use \StripeSDK\DTOs\V1\Issuing\Authorizations\ByAuthorization\Decline\Post;
use \StripeSDK\Path\V1\Issuing\Authorizations\ByAuthorization\Decline;

final class DeclineApi extends StripeSDK
{
    public static function postByAuthorization(
        Decline $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): Authorization|Error|null {
        /** @var Authorization|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/issuing/authorizations/{authorization}/decline',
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
            responses: [200 => Authorization::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
