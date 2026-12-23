<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Invoices\CreatePreview;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostInvoicesCreatePreviewBodyDiscounts, PostInvoicesCreatePreviewBodyInvoiceItems, StringMap
};
use \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\{
    AutomaticTax, CustomerDetails, Issuer, ScheduleDetails, SubscriptionDetails
};
use \StripeSDK\Enums\V1\Invoices\CreatePreview\PostPreviewMode;

final class Post extends DTO
{
    public AutomaticTax $automatic_tax;

    public string $currency;

    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $customer_account;

    public CustomerDetails $customer_details;

    public PostInvoicesCreatePreviewBodyDiscounts|string $discounts;

    public StringMap $expand;

    public PostInvoicesCreatePreviewBodyInvoiceItems $invoice_items;

    public Issuer $issuer;

    public string $on_behalf_of;

    public PostPreviewMode $preview_mode;

    #[Length(max: 5000)]
    public string $schedule;

    public ScheduleDetails $schedule_details;

    #[Length(max: 5000)]
    public string $subscription;

    public SubscriptionDetails $subscription_details;
}
