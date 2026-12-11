<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Indicates if the person or any of their representatives, family members, or other closely related persons, declares that they hold or have held an important public job or function, in any jurisdiction.
 *
 * Used by:
 * - person.Political_exposure
 * - V1.Accounts.Post.Individual.Political_exposure
 * - V1.Accounts.ByAccount.Post.Individual.Political_exposure
 * - V1.Accounts.ByAccount.People.Post.Political_exposure
 * - V1.Accounts.ByAccount.People.ByPerson.Post.Political_exposure
 * - V1.Accounts.ByAccount.Persons.Post.Political_exposure
 * - V1.Accounts.ByAccount.Persons.ByPerson.Post.Political_exposure
 * - V1.Tokens.Post.Account.Individual.Political_exposure
 * - V1.Tokens.Post.Person.Political_exposure
 */
enum PoliticalExposureEnum: string
{
    case Existing = 'existing';
    case None = 'none';
}
