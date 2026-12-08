<?php

declare(strict_types=1);

namespace StripeSDK\V1\Accounts\ByAccount;

final class Persons extends \StripeSDK\StripeAPISDK
{
    /** GET /v1/accounts/{account}/persons [operationId: GetAccountsAccountPersons] */
    /**
     * List all persons
     *
     * <p>Returns a list of people associated with the account’s legal entity. The people are returned sorted by creation date, with the most recent people appearing first.</p>
     */
    public static function get(string $account, \StripeSDK\Bodies\Form\V1\Accounts\ByAccount\Persons\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Accounts\ByAccount\Persons\Get $query = null): \StripeSDK\Responses\V1\Accounts\ByAccount\Persons\GetStatus200|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Accounts\ByAccount\Persons::class)->get($account, $body, $query);
    }

    /** POST /v1/accounts/{account}/persons [operationId: PostAccountsAccountPersons] */
    /**
     * Create a person
     *
     * <p>Creates a new person.</p>
     */
    public static function post(string $account, \StripeSDK\Bodies\Form\V1\Accounts\ByAccount\Persons\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\Person|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Accounts\ByAccount\Persons::class)->post($account, $body);
    }

    /** DELETE /v1/accounts/{account}/persons/{person} [operationId: DeleteAccountsAccountPersonsPerson] */
    /**
     * Delete a person
     *
     * <p>Deletes an existing person’s relationship to the account’s legal entity. Any person with a relationship for an account can be deleted through the API, except if the person is the <code>representative</code>. If your integration is using the <code>executive</code> parameter, you cannot delete the only verified <code>executive</code> on file.</p>
     */
    public static function deleteByPerson(\StripeSDK\PathParams\V1\Accounts\ByAccount\Persons\ByPerson $identifier, \StripeSDK\Bodies\Form\V1\Accounts\ByAccount\Persons\ByPerson\Delete|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\Deleted\Person|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Accounts\ByAccount\Persons::class)->deleteByPerson($identifier, $body);
    }

    /** GET /v1/accounts/{account}/persons/{person} [operationId: GetAccountsAccountPersonsPerson] */
    /**
     * Retrieve a person
     *
     * <p>Retrieves an existing person.</p>
     */
    public static function getByPerson(\StripeSDK\PathParams\V1\Accounts\ByAccount\Persons\ByPerson $identifier, \StripeSDK\Bodies\Form\V1\Accounts\ByAccount\Persons\ByPerson\Get|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value, ?\StripeSDK\Params\Query\V1\Accounts\ByAccount\Persons\ByPerson\Get $query = null): \StripeSDK\DTOs\Person|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Accounts\ByAccount\Persons::class)->getByPerson($identifier, $body, $query);
    }

    /** POST /v1/accounts/{account}/persons/{person} [operationId: PostAccountsAccountPersonsPerson] */
    /**
     * Update a person
     *
     * <p>Updates an existing person.</p>
     */
    public static function postByPerson(\StripeSDK\PathParams\V1\Accounts\ByAccount\Persons\ByPerson $identifier, \StripeSDK\Bodies\Form\V1\Accounts\ByAccount\Persons\ByPerson\Post|\SDKGenerator\Runtime\Omitted $body = \SDKGenerator\Runtime\Omitted::Value): \StripeSDK\DTOs\Person|\StripeSDK\DTOs\Error|null
    {
        return self::client()->resource(\StripeSDK\Resources\V1\Accounts\ByAccount\Persons::class)->postByPerson($identifier, $body);
    }
}
