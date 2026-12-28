<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Customers\ByCustomer;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\{Error, FundingInstructions as DTOsFundingInstructions};
use \StripeSDK\DTOs\V1\Customers\ByCustomer\FundingInstructions\Post;
use \StripeSDK\Path\V1\Customers\ByCustomer\FundingInstructions;

final class FundingInstructionsApi extends StripeSDK
{
    public static function postByCustomer(
        FundingInstructions $path,
        Post $body,
        ?Connector $connector = null,
    ): DTOsFundingInstructions|Error|null {
        /** @var DTOsFundingInstructions|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/customers/{customer}/funding_instructions',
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
            responses: [200 => DTOsFundingInstructions::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
