<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, PostTerminalConnectionTokensBody, TerminalConnectionToken};

final class V1TerminalConnectionTokensApi extends StripeSDK
{
    public static function post(
        PostTerminalConnectionTokensBody|null $body = null,
        ?Connector $connector = null,
    ): TerminalConnectionToken|Error|null {
        /** @var TerminalConnectionToken|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/terminal/connection_tokens',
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
            responses: [200 => TerminalConnectionToken::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
