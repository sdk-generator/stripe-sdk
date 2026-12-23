<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{
    Error, IssuingPersonalizationDesign, PostTestHelpersIssuingPersonalizationDesignsPersonalizationDesignRejectBody
};
use \StripeSDK\Path\PersonalizationDesignPath;

final class V1TestHelpersIssuingPersonalizationDesignsRejectApi extends StripeSDK
{
    public static function postByPersonalizationDesign(
        PersonalizationDesignPath $path,
        PostTestHelpersIssuingPersonalizationDesignsPersonalizationDesignRejectBody $body,
        ?Connector $connector = null,
    ): IssuingPersonalizationDesign|Error|null {
        /** @var IssuingPersonalizationDesign|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/test_helpers/issuing/personalization_designs/{personalization_design}/reject',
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
            responses: [200 => IssuingPersonalizationDesign::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
