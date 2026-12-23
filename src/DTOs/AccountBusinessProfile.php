<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\AccountBusinessProfileMinorityOwnedBusinessDesignation;

final class AccountBusinessProfile extends DTO
{
    public ?AccountAnnualRevenue $annual_revenue;

    public ?int $estimated_worker_count;

    #[Length(max: 5000), NullableField]
    public ?string $mcc;

    public ?AccountBusinessProfileMinorityOwnedBusinessDesignation $minority_owned_business_designation;

    public AccountMonthlyEstimatedRevenue $monthly_estimated_revenue;

    #[Length(max: 5000), NullableField]
    public ?string $name;

    #[Length(max: 40000), NullableField]
    public ?string $product_description;

    #[Length(max: 5000), NullableField]
    public ?string $specified_commercial_transactions_act_url;

    public ?Address $support_address;

    #[Length(max: 5000), NullableField]
    public ?string $support_email;

    #[Length(max: 5000), NullableField]
    public ?string $support_phone;

    #[Length(max: 5000), NullableField]
    public ?string $support_url;

    #[Length(max: 5000), NullableField]
    public ?string $url;
}
