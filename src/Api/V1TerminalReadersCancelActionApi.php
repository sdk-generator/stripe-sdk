<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Attributes\Discriminator;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\DeletedTerminal\Reader as Reader2;
use \StripeSDK\DTOs\Terminal\Reader;
use \StripeSDK\DTOs\V1\Terminal\Readers\ByReader\CancelAction\Post;
use \StripeSDK\Path\ReaderPath;

final class V1TerminalReadersCancelActionApi extends StripeSDK
{
    public static function postByReader(
        ReaderPath $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): Reader|Reader2|Error|null {
        /** @var Reader|Reader2|Error|null $result */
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
            responses: [200 => new Discriminator('deleted', ['true' => Reader2::class], whenMissing: Reader::class), 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
