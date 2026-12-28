<?php
declare(strict_types=1);

namespace StripeSDK\Api\V1\Treasury\FinancialAccounts\ByFinancialAccount;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTOs\Error;
use \StripeSDK\DTOs\Treasury\FinancialAccountFeatures;
use \StripeSDK\DTOs\V1\Treasury\FinancialAccounts\ByFinancialAccount\Features\Post;
use \StripeSDK\Path\V1\Treasury\FinancialAccounts\ByFinancialAccount\Features;
use \StripeSDK\Query\V1\Treasury\FinancialAccounts\ByFinancialAccount\Features\Get;

final class FeaturesApi extends StripeSDK
{
    public static function getByFinancialAccount(
        Features $path,
        ?Get $query = null,
        ?Connector $connector = null,
    ): FinancialAccountFeatures|Error|null {
        /** @var FinancialAccountFeatures|Error|null $result */
        $result = self::call(
            method: Methods::GET,
            uri: '/v1/treasury/financial_accounts/{financial_account}/features',
            path: $path,
            query: $query,
            requirements: [
                [
                    'basicAuth' => [],
                ],
                [
                    'bearerAuth' => [],
                ],
            ],
            responses: [200 => FinancialAccountFeatures::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByFinancialAccount(
        Features $path,
        Post|null $body = null,
        ?Connector $connector = null,
    ): FinancialAccountFeatures|Error|null {
        /** @var FinancialAccountFeatures|Error|null $result */
        $result = self::call(
            method: Methods::POST,
            uri: '/v1/treasury/financial_accounts/{financial_account}/features',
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
            responses: [200 => FinancialAccountFeatures::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
