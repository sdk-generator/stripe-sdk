<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Attributes\Discriminator;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{DeletedTerminalReader, Error, PostTerminalReadersReaderCancelActionBody, TerminalReader};
use \StripeSDK\Path\ReaderPath;

final class V1TerminalReadersCancelActionApi extends StripeSDK
{
    public static function postByReader(
        ReaderPath $path,
        PostTerminalReadersReaderCancelActionBody|null $body = null,
        ?Connector $connector = null,
    ): TerminalReader|DeletedTerminalReader|Error|null {
        /** @var TerminalReader|DeletedTerminalReader|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/terminal/readers/{reader}/cancel_action',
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
            responses: [200 => new Discriminator('deleted', ['true' => DeletedTerminalReader::class], whenMissing: TerminalReader::class), 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
