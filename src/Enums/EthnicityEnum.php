<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Used by:
 * - person_ethnicity_details.EthnicityItem
 * - V1.Accounts.ByAccount.People.Post.Us_cfpb_data.Ethnicity_details.EthnicityItem
 * - V1.Accounts.ByAccount.People.ByPerson.Post.Us_cfpb_data.Ethnicity_details.EthnicityItem
 * - V1.Accounts.ByAccount.Persons.Post.Us_cfpb_data.Ethnicity_details.EthnicityItem
 * - V1.Accounts.ByAccount.Persons.ByPerson.Post.Us_cfpb_data.Ethnicity_details.EthnicityItem
 * - V1.Tokens.Post.Person.Us_cfpb_data.Ethnicity_details.EthnicityItem
 */
enum EthnicityEnum: string
{
    case Cuban = 'cuban';
    case HispanicOrLatino = 'hispanic_or_latino';
    case Mexican = 'mexican';
    case NotHispanicOrLatino = 'not_hispanic_or_latino';
    case OtherHispanicOrLatino = 'other_hispanic_or_latino';
    case PreferNotToAnswer = 'prefer_not_to_answer';
    case PuertoRican = 'puerto_rican';
}
