<?php
declare(strict_types=1);

namespace StripeSDK\Api;

use \SDKClient\Methods;
use \SDKRuntime\Connector;
use \StripeSDK\StripeSDK;
use \StripeSDK\DTO\{Error, PostTreasuryFinancialAccountsFinancialAccountFeaturesBody, TreasuryFinancialAccountFeatures};
use \StripeSDK\Path\FinancialAccountPath;
use \StripeSDK\Query\ExpandQuery;

final class V1TreasuryFinancialAccountsFeaturesApi extends StripeSDK
{
    public static function getByFinancialAccount(
        FinancialAccountPath $path,
        ?ExpandQuery $query = null,
        ?Connector $connector = null,
    ): TreasuryFinancialAccountFeatures|Error|null {
        /** @var TreasuryFinancialAccountFeatures|Error|null $result */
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
            responses: [200 => TreasuryFinancialAccountFeatures::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }

    public static function postByFinancialAccount(
        FinancialAccountPath $path,
        PostTreasuryFinancialAccountsFinancialAccountFeaturesBody|null $body = null,
        ?Connector $connector = null,
    ): TreasuryFinancialAccountFeatures|Error|null {
        /** @var TreasuryFinancialAccountFeatures|Error|null $result */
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
            responses: [200 => TreasuryFinancialAccountFeatures::class, 'default' => Error::class],
            connector: self::connection($connector),
        );
        return $result;
    }
}
