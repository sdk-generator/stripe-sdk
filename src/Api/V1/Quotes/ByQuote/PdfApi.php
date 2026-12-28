<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Quotes\ByQuote;

use \Psr\Http\Message\ResponseInterface;
use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\Path\V1\Quotes\ByQuote\Pdf;
use \StripeSDK\Query\V1\Quotes\ByQuote\Pdf\Get;

final class PdfApi extends StripeSDK
{
    public static function getByQuote(
        Pdf $path,
        ?Get $query = null,
        ?Connector $connector = null,
        string|int|null $server = 'https://files.stripe.com',
    ): ResponseInterface|Error|null {
        /** @var ResponseInterface|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/quotes/{quote}/pdf',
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
            stream: true,
            responses: [200 => ResponseInterface::class, 'default' => Error::class],
            connector: self::connection($connector, $server),
        );
        return $result;
    }
}
