<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostAccountsAccountBodyBusinessProfileMinorityOwnedBusinessDesignation;
use \StripeSDK\DTOs\V1\Accounts\ByAccount\Post\BusinessProfile\{AnnualRevenue, MonthlyEstimatedRevenue, SupportAddress};

final class BusinessProfile extends DTO
{
    public AnnualRevenue $annual_revenue;

    public int $estimated_worker_count;

    #[Length(max: 4)]
    public string $mcc;

    public PostAccountsAccountBodyBusinessProfileMinorityOwnedBusinessDesignation $minority_owned_business_designation;

    public MonthlyEstimatedRevenue $monthly_estimated_revenue;

    #[Length(max: 5000)]
    public string $name;

    #[Length(max: 40000)]
    public string $product_description;

    public string $specified_commercial_transactions_act_url;

    public SupportAddress $support_address;

    public string $support_email;

    #[Length(max: 5000)]
    public string $support_phone;

    public string $support_url;

    public string $url;
}
