<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\TestHelpers\Issuing\PersonalizationDesigns\ByPersonalizationDesign;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Issuing\PersonalizationDesign;
use \StripeSDK\DTOs\V1\TestHelpers\Issuing\PersonalizationDesigns\ByPersonalizationDesign\Deactivate\Post;
use \StripeSDK\Path\V1\TestHelpers\Issuing\PersonalizationDesigns\ByPersonalizationDesign\Deactivate;

final class DeactivateApi extends StripeSDK
{
    public static function postByPersonalizationDesign(
        Deactivate $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): PersonalizationDesign|Error|null {
        /** @var PersonalizationDesign|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/test_helpers/issuing/personalization_designs/{personalization_design}/deactivate',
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
            responses: [200 => PersonalizationDesign::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
