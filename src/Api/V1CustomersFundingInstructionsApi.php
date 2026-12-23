<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, FundingInstructions, PostCustomersCustomerFundingInstructionsBody};
use \StripeSDK\Path\CustomerPath;

final class V1CustomersFundingInstructionsApi extends StripeSDK
{
    public static function postByCustomer(
        CustomerPath $path,
        PostCustomersCustomerFundingInstructionsBody $body,
        ?Connector $connector = null,
    ): FundingInstructions|Error|null {
        /** @var FundingInstructions|Error|null $result */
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
            responses: [200 => FundingInstructions::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
