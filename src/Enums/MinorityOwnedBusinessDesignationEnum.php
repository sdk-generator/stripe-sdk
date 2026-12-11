<?php

declare(strict_types=1);

namespace StripeSDK\Enums;

/**
 * Used by:
 * - account_business_profile.Minority_owned_business_designationItem
 * - V1.Accounts.Post.Business_profile.Minority_owned_business_designationItem
 * - V1.Accounts.ByAccount.Post.Business_profile.Minority_owned_business_designationItem
 */
enum MinorityOwnedBusinessDesignationEnum: string
{
    case LgbtqiOwnedBusiness = 'lgbtqi_owned_business';
    case MinorityOwnedBusiness = 'minority_owned_business';
    case NoneOfTheseApply = 'none_of_these_apply';
    case PreferNotToAnswer = 'prefer_not_to_answer';
    case WomenOwnedBusiness = 'women_owned_business';
}
