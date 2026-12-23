<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetQuotesQuoteComputedUpfrontLineItemsResponse200};
use \StripeSDK\Path\QuotePath;
use \StripeSDK\Query\EndingBeforeExpandLimitStartingAfterQuery0407303d;

final class V1QuotesComputedUpfrontLineItemsApi extends StripeSDK
{
    public static function getByQuote(
        QuotePath $path,
        ?EndingBeforeExpandLimitStartingAfterQuery0407303d $query = null,
        ?Connector $connector = null,
    ): GetQuotesQuoteComputedUpfrontLineItemsResponse200|Error|null {
        /** @var GetQuotesQuoteComputedUpfrontLineItemsResponse200|Error|null $result */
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
            responses: [200 => GetQuotesQuoteComputedUpfrontLineItemsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
