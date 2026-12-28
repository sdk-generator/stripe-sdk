<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\CreditNotes;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{CreditNote, Error};
use \StripeSDK\Query\V1\CreditNotes\Preview\Get;

final class PreviewApi extends StripeSDK
{
    public static function get(
        Get $query,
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
