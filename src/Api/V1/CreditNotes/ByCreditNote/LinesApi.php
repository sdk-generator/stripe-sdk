<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\CreditNotes\ByCreditNote;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\V1\CreditNotes\ByCreditNote\Lines\Get\Response200;
use \StripeSDK\Path\V1\CreditNotes\ByCreditNote\Lines;
use \StripeSDK\Query\V1\CreditNotes\ByCreditNote\Lines\Get;

final class LinesApi extends StripeSDK
{
    public static function getByCreditNote(
        Lines $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): Response200|Error|null {
        /** @var Response200|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/credit_notes/{credit_note}/lines',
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
