<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetCreditNotesPreviewLinesResponse200};
use \StripeSDK\Query\GetCreditNotesPreviewLinesQuery;

final class V1CreditNotesPreviewLinesApi extends StripeSDK
{
    public static function get(
        GetCreditNotesPreviewLinesQuery $query,
        ?Connector $connector = null,
    ): GetCreditNotesPreviewLinesResponse200|Error|null {
        /** @var GetCreditNotesPreviewLinesResponse200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/credit_notes/preview/lines',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => GetCreditNotesPreviewLinesResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
