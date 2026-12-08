<?php

declare(strict_types=1);

namespace StripeSDK\V1\Issuing;

final class Tokens extends \StripeSDK\StripeAPISDK
{
    /** GET /v1/issuing/tokens [operationId: GetIssuingTokens] */
    /**
     * List all issuing tokens for card
     *
     * <p>Lists all Issuing <code>Token</code> objects for a given card.</p>
     */
    public static function get(\StripeSDK\Bodies\Form\V1\Issuing\Tokens\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Issuing\Tokens\Get $query = null): \StripeSDK\Responses\V1\Issuing\Tokens\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Issuing\Tokens::class)->get($body, $query);
    }

    /** GET /v1/issuing/tokens/{token} [operationId: GetIssuingTokensToken] */
    /**
     * Retrieve an issuing token
     *
     * <p>Retrieves an Issuing <code>Token</code> object.</p>
     */
    public static function getByToken(string $token, \StripeSDK\Bodies\Form\V1\Issuing\Tokens\ByToken\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Issuing\Tokens\ByToken\Get $query = null): \StripeSDK\DTOs\Issuing\Token|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Issuing\Tokens::class)->getByToken($token, $body, $query);
    }

    /** POST /v1/issuing/tokens/{token} [operationId: PostIssuingTokensToken] */
    /**
     * Update a token status
     *
     * <p>Attempts to update the specified Issuing <code>Token</code> object to the status specified.</p>
     */
    public static function postByToken(string $token, \StripeSDK\Bodies\Form\V1\Issuing\Tokens\ByToken\Post $body): \StripeSDK\DTOs\Issuing\Token|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Issuing\Tokens::class)->postByToken($token, $body);
    }
}
