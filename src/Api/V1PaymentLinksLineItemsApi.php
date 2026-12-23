<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetPaymentLinksPaymentLinkLineItemsResponse200};
use \StripeSDK\Path\PaymentLinkPath;
use \StripeSDK\Query\EndingBeforeExpandLimitStartingAfterQuery0407303d;

final class V1PaymentLinksLineItemsApi extends StripeSDK
{
    public static function getByPaymentLink(
        PaymentLinkPath $path,
        ?EndingBeforeExpandLimitStartingAfterQuery0407303d $query = null,
        ?Connector $connector = null,
    ): GetPaymentLinksPaymentLinkLineItemsResponse200|Error|null {
        /** @var GetPaymentLinksPaymentLinkLineItemsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/payment_links/{payment_link}/line_items',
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
            responses: [200 => GetPaymentLinksPaymentLinkLineItemsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
