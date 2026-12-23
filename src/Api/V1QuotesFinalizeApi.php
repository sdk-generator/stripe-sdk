<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, PostQuotesQuoteFinalizeBody, Quote};
use \StripeSDK\Path\QuotePath;

final class V1QuotesFinalizeApi extends StripeSDK
{
    public static function postByQuote(
        QuotePath $path,
        PostQuotesQuoteFinalizeBody|null $body = null,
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
