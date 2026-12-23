<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostAccountsAccountBodyBusinessProfileMinorityOwnedBusinessDesignation;

final class PostAccountsAccountBodyBusinessProfile extends DTO
{
    public PostAccountsAccountBodyBusinessProfileAnnualRevenue $annual_revenue;

    public int $estimated_worker_count;

    #[Length(max: 4)]
    public string $mcc;

    public PostAccountsAccountBodyBusinessProfileMinorityOwnedBusinessDesignation $minority_owned_business_designation;

    public PostAccountsAccountBodyBusinessProfileMonthlyEstimatedRevenue $monthly_estimated_revenue;

    #[Length(max: 5000)]
    public string $name;

    #[Length(max: 40000)]
    public string $product_description;

    public string $specified_commercial_transactions_act_url;

    public PostAccountsAccountBodyBusinessProfileSupportAddress $support_address;

    public string $support_email;

    #[Length(max: 5000)]
    public string $support_phone;

    public string $support_url;

    public string $url;
}
