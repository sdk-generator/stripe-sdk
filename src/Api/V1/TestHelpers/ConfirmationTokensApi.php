<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\TestHelpers;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{ConfirmationToken, Error};
use \StripeSDK\DTOs\V1\TestHelpers\ConfirmationTokens\Post;

final class ConfirmationTokensApi extends StripeSDK
{
    public static function post(
        Post|null $body = null,
        ?Connector $connector = null,
    ): ConfirmationToken|Error|null {
        /** @var ConfirmationToken|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/test_helpers/confirmation_tokens',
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
            responses: [200 => ConfirmationToken::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
