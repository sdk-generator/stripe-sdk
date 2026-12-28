<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Quotes\ByQuote;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, Quote};
use \StripeSDK\DTOs\V1\Quotes\ByQuote\Finalize\Post;
use \StripeSDK\Path\V1\Quotes\ByQuote\Finalize;

final class FinalizeApi extends StripeSDK
{
    public static function postByQuote(
        Finalize $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): Quote|Error|null {
        /** @var Quote|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/quotes/{quote}/finalize',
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
            responses: [200 => Quote::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
