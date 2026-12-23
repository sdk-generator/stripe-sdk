<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetQuotesQuoteLineItemsResponse200};
use \StripeSDK\Path\QuotePath;
use \StripeSDK\Query\EndingBeforeExpandLimitStartingAfterQuery0407303d;

final class V1QuotesLineItemsApi extends StripeSDK
{
    public static function getByQuote(
        QuotePath $path,
        ?EndingBeforeExpandLimitStartingAfterQuery0407303d $query = null,
        ?Connector $connector = null,
    ): GetQuotesQuoteLineItemsResponse200|Error|null {
        /** @var GetQuotesQuoteLineItemsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/quotes/{quote}/line_items',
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
            responses: [200 => GetQuotesQuoteLineItemsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
