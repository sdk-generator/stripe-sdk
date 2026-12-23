<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{CreditNote, Error};
use \StripeSDK\Query\GetCreditNotesPreviewQuery;

final class V1CreditNotesPreviewApi extends StripeSDK
{
    public static function get(
        GetCreditNotesPreviewQuery $query,
        ?Connector $connector = null,
    ): CreditNote|Error|null {
        /** @var CreditNote|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/credit_notes/preview',
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => CreditNote::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
