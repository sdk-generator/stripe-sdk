<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, GetCreditNotesCreditNoteLinesResponse200};
use \StripeSDK\Path\CreditNotePath;
use \StripeSDK\Query\EndingBeforeExpandLimitStartingAfterQuery0407303d;

final class V1CreditNotesLinesApi extends StripeSDK
{
    public static function getByCreditNote(
        CreditNotePath $path,
        ?EndingBeforeExpandLimitStartingAfterQuery0407303d $query = null,
        ?Connector $connector = null,
    ): GetCreditNotesCreditNoteLinesResponse200|Error|null {
        /** @var GetCreditNotesCreditNoteLinesResponse200|Error|null $result */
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
            responses: [200 => GetCreditNotesCreditNoteLinesResponse200::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
