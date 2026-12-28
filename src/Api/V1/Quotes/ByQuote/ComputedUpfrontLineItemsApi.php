<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Quotes\ByQuote;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\V1\Quotes\ByQuote\ComputedUpfrontLineItems\Get\Response200;
use \StripeSDK\Path\V1\Quotes\ByQuote\ComputedUpfrontLineItems;
use \StripeSDK\Query\V1\Quotes\ByQuote\ComputedUpfrontLineItems\Get;

final class ComputedUpfrontLineItemsApi extends StripeSDK
{
    public static function getByQuote(
        ComputedUpfrontLineItems $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/quotes/{quote}/computed_upfront_line_items',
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
            responses: [200 => Response200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
