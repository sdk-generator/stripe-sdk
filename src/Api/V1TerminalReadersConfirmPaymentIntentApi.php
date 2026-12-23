<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, PostTerminalReadersReaderConfirmPaymentIntentBody, TerminalReader};
use \StripeSDK\Path\ReaderPath;

final class V1TerminalReadersConfirmPaymentIntentApi extends StripeSDK
{
    public static function postByReader(
        ReaderPath $path,
        PostTerminalReadersReaderConfirmPaymentIntentBody $body,
        ?Connector $connector = null,
    ): TerminalReader|Error|null {
        /** @var TerminalReader|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/terminal/readers/{reader}/confirm_payment_intent',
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
