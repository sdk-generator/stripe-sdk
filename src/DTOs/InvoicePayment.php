<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class InvoicePayment extends DTO
{
    public ?int $amount_paid;

    #[Required]
    public int $amount_requested;

    #[Required]
    public int $created;

    #[Required, Length(max: 5000)]
    public string $currency;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Discriminator('deleted', ['true' => DeletedInvoice::class], whenMissing: Invoice::class), Required]
    public string|Invoice|DeletedInvoice $invoice;

    #[Required]
    public bool $is_default;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'invoice_payment';

    #[Required]
    public InvoicesPaymentsInvoicePaymentAssociatedPayment $payment;

    #[Required, Length(max: 5000)]
    public string $status;

    #[Required]
    public InvoicesPaymentsInvoicePaymentStatusTransitions $status_transitions;
}
