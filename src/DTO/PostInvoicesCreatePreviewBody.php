<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{
    PostInvoicesCreatePreviewBodyDiscounts, PostInvoicesCreatePreviewBodyInvoiceItems, StringMap
};
use \StripeSDK\Enums\PreviewMode;

final class PostInvoicesCreatePreviewBody extends DTO
{
    public PostInvoicesCreatePreviewBodyAutomaticTax $automatic_tax;

    public string $currency;

    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $customer_account;

    public PostInvoicesCreatePreviewBodyCustomerDetails $customer_details;

    public PostInvoicesCreatePreviewBodyDiscounts|string $discounts;

    public StringMap $expand;

    public PostInvoicesCreatePreviewBodyInvoiceItems $invoice_items;

    public PostInvoicesCreatePreviewBodyIssuer $issuer;

    public string $on_behalf_of;

    public PreviewMode $preview_mode;

    #[Length(max: 5000)]
    public string $schedule;

    public PostInvoicesCreatePreviewBodyScheduleDetails $schedule_details;

    #[Length(max: 5000)]
    public string $subscription;

    public PostInvoicesCreatePreviewBodySubscriptionDetails $subscription_details;
}
