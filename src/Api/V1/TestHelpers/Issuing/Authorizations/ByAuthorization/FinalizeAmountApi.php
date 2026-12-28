<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\TestHelpers\Issuing\Authorizations\ByAuthorization;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Issuing\Authorization;
use \StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\ByAuthorization\FinalizeAmount\Post;
use \StripeSDK\Path\V1\TestHelpers\Issuing\Authorizations\ByAuthorization\FinalizeAmount;

final class FinalizeAmountApi extends StripeSDK
{
    public static function postByAuthorization(
        FinalizeAmount $path,
        Post $body,
        ?Connector $connector = null,
    ): Authorization|Error|null {
        /** @var Authorization|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/test_helpers/issuing/authorizations/{authorization}/finalize_amount',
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
