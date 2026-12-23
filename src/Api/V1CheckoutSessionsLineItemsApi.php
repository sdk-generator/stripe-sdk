<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetCheckoutSessionsSessionLineItemsResponse200};
use \StripeSDK\Path\SessionPath1ca558d2;
use \StripeSDK\Query\EndingBeforeExpandLimitStartingAfterQuery0407303d;

final class V1CheckoutSessionsLineItemsApi extends StripeSDK
{
    public static function getBySession(
        SessionPath1ca558d2 $path,
        ?EndingBeforeExpandLimitStartingAfterQuery0407303d $query = null,
        ?Connector $connector = null,
    ): GetCheckoutSessionsSessionLineItemsResponse200|Error|null {
        /** @var GetCheckoutSessionsSessionLineItemsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/checkout/sessions/{session}/line_items',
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
            responses: [200 => GetCheckoutSessionsSessionLineItemsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
