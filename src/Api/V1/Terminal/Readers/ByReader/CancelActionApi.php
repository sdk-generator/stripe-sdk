<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Terminal\Readers\ByReader;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \SDKRuntime\Attributes\Discriminator;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\DeletedTerminal\Reader as DeletedTerminalReader;
use \StripeSDK\DTOs\Terminal\Reader;
use \StripeSDK\DTOs\V1\Terminal\Readers\ByReader\CancelAction\Post;
use \StripeSDK\Path\V1\Terminal\Readers\ByReader\CancelAction;

final class CancelActionApi extends StripeSDK
{
    public static function postByReader(
        CancelAction $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): Reader|DeletedTerminalReader|Error|null {
        /** @var Reader|DeletedTerminalReader|Error|null $result */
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
            responses: [200 => new Discriminator('deleted', ['true' => DeletedTerminalReader::class], whenMissing: Reader::class), 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
