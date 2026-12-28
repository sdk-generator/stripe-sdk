<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{ConfirmationToken, Error};
use \StripeSDK\Path\V1\ConfirmationTokens\ByConfirmationToken;
use \StripeSDK\Query\V1\ConfirmationTokens\ByConfirmationToken\Get;

final class ConfirmationTokensApi extends StripeSDK
{
    public static function getByConfirmationToken(
        ByConfirmationToken $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): ConfirmationToken|Error|null {
        /** @var ConfirmationToken|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/confirmation_tokens/{confirmation_token}',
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
            responses: [200 => ConfirmationToken::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
