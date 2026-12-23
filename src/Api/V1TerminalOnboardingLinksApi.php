<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Terminal\OnboardingLink;
use \StripeSDK\DTOs\V1\Terminal\OnboardingLinks\Post;

final class V1TerminalOnboardingLinksApi extends StripeSDK
{
    public static function post(
        Post $body,
        ?Connector $connector = null,
    ): OnboardingLink|Error|null {
        /** @var OnboardingLink|Error|null $result */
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
            responses: [200 => OnboardingLink::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
