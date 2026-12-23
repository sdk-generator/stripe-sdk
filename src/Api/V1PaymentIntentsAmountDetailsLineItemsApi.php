<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetPaymentIntentsIntentAmountDetailsLineItemsResponse200};
use \StripeSDK\Path\IntentPath;
use \StripeSDK\Query\EndingBeforeExpandLimitStartingAfterQuery0407303d;

final class V1PaymentIntentsAmountDetailsLineItemsApi extends StripeSDK
{
    public static function getByIntent(
        IntentPath $path,
        ?EndingBeforeExpandLimitStartingAfterQuery0407303d $query = null,
        ?Connector $connector = null,
    ): GetPaymentIntentsIntentAmountDetailsLineItemsResponse200|Error|null {
        /** @var GetPaymentIntentsIntentAmountDetailsLineItemsResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/payment_intents/{intent}/amount_details_line_items',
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
            responses: [200 => GetPaymentIntentsIntentAmountDetailsLineItemsResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
