<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetInvoicesSearchResponse200};
use \StripeSDK\Query\GetInvoicesSearchQuery;

final class V1InvoicesSearchApi extends StripeSDK
{
    public static function get(
        GetInvoicesSearchQuery $query,
        ?Connector $connector = null,
    ): GetInvoicesSearchResponse200|Error|null {
        /** @var GetInvoicesSearchResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/invoices/search',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetInvoicesSearchResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
