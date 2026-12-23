<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{ConfirmationToken, Error, PostTestHelpersConfirmationTokensBody};

final class V1TestHelpersConfirmationTokensApi extends StripeSDK
{
    public static function post(
        PostTestHelpersConfirmationTokensBody|null $body = null,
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
