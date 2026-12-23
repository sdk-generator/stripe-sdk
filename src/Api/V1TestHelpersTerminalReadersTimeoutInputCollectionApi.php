<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, PostTestHelpersTerminalReadersReaderTimeoutInputCollectionBody, TerminalReader};
use \StripeSDK\Path\ReaderPath;

final class V1TestHelpersTerminalReadersTimeoutInputCollectionApi extends StripeSDK
{
    public static function postByReader(
        ReaderPath $path,
        PostTestHelpersTerminalReadersReaderTimeoutInputCollectionBody|null $body = null,
        ?Connector $connector = null,
    ): TerminalReader|Error|null {
        /** @var TerminalReader|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/test_helpers/terminal/readers/{reader}/timeout_input_collection',
            path: $path,
            body: $body,
            contentType: 'application/x-www-form-urlencoded',
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => TerminalReader::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
