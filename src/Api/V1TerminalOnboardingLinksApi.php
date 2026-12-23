<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, PostTerminalOnboardingLinksBody, TerminalOnboardingLink};

final class V1TerminalOnboardingLinksApi extends StripeSDK
{
    public static function post(
        PostTerminalOnboardingLinksBody $body,
        ?Connector $connector = null,
    ): TerminalOnboardingLink|Error|null {
        /** @var TerminalOnboardingLink|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/terminal/onboarding_links',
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
            responses: [200 => TerminalOnboardingLink::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
