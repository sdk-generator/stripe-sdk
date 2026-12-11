<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\Customers;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'address' => 'nested',
        'business_name' => 'nested',
        'cash_balance' => 'nested',
        'expand' => 'nested',
        'individual_name' => 'nested',
        'invoice_settings' => 'nested',
        'metadata' => 'nested',
        'preferred_locales' => 'nested',
        'shipping' => 'nested',
        'tax' => 'nested',
        'tax_id_data' => 'nested',
    ];

    protected const array VALIDATION = [
        'business_name' => [
            'maxLength' => 150,
        ],
        'description' => [
            'maxLength' => 5000,
        ],
        'email' => [
            'maxLength' => 512,
        ],
        'individual_name' => [
            'maxLength' => 150,
        ],
        'invoice_prefix' => [
            'maxLength' => 5000,
        ],
        'name' => [
            'maxLength' => 256,
        ],
        'payment_method' => [
            'maxLength' => 5000,
        ],
        'phone' => [
            'maxLength' => 20,
        ],
        'source' => [
            'maxLength' => 5000,
        ],
        'test_clock' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * The customer's address. Learn about [country-specific requirements for calculating tax](https://docs.stripe.com/invoicing/taxes?dashboard-or-api=dashboard#set-up-customer).
     */
    public \StripeSDK\DTOs\V1\Customers\Post\CustomersAddressDTO|\SDKGenerator\Runtime\Clear $address;
    /**
     * An integer amount in cents (or local equivalent) that represents the customer's current balance, which affect the customer's future invoices. A negative amount represents a credit that decreases the amount due on an invoice; a positive amount increases the amount due on an invoice.
     */
    public int $balance;
    /**
     * The customer's business name. This may be up to *150 characters*.
     */
    public string|\SDKGenerator\Runtime\Clear $business_name {
        set {
            $this->assigning('business_name', $value);
            $this->business_name = $value;
        }
    }
    /**
     * Balance information and default balance settings for this customer.
     */
    public \StripeSDK\DTOs\V1\Customers\Post\CashBalanceDTO $cash_balance;
    /**
     * An arbitrary string that you can attach to a customer object. It is displayed alongside the customer in the dashboard.
     */
    public string $description {
        set {
            $this->assigning('description', $value);
            $this->description = $value;
        }
    }
    /**
     * Customer's email address. It's displayed alongside the customer in your dashboard and can be useful for searching and tracking. This may be up to *512 characters*.
     */
    public string $email {
        set {
            $this->assigning('email', $value);
            $this->email = $value;
        }
    }
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * The customer's full name. This may be up to *150 characters*.
     */
    public string|\SDKGenerator\Runtime\Clear $individual_name {
        set {
            $this->assigning('individual_name', $value);
            $this->individual_name = $value;
        }
    }
    /**
     * The prefix for the customer used to generate unique invoice numbers. Must be 1–12 uppercase letters or numbers.
     */
    public string $invoice_prefix {
        set {
            $this->assigning('invoice_prefix', $value);
            $this->invoice_prefix = $value;
        }
    }
    /**
     * Default invoice settings for this customer.
     */
    public \StripeSDK\DTOs\V1\Customers\Post\InvoiceSettingsDTO $invoice_settings;
    /**
     * Set of [key-value pairs](https://docs.stripe.com/api/metadata) that you can attach to an object. This can be useful for storing additional information about the object in a structured format. Individual keys can be unset by posting an empty value to them. All keys can be unset by posting an empty value to `metadata`.
     */
    public \StripeSDK\DTOs\V1\Customers\Post\CustomersMetadataMap|\SDKGenerator\Runtime\Clear $metadata;
    /**
     * The customer's full name or business name.
     */
    public string $name {
        set {
            $this->assigning('name', $value);
            $this->name = $value;
        }
    }
    /**
     * The sequence to be used on the customer's next invoice. Defaults to 1.
     */
    public int $next_invoice_sequence;
    public string $payment_method {
        set {
            $this->assigning('payment_method', $value);
            $this->payment_method = $value;
        }
    }
    /**
     * The customer's phone number.
     */
    public string $phone {
        set {
            $this->assigning('phone', $value);
            $this->phone = $value;
        }
    }
    /**
     * Customer's preferred languages, ordered by preference.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $preferred_locales;
    /**
     * The customer's shipping information. Appears on invoices emailed to this customer.
     */
    public \StripeSDK\DTOs\V1\Customers\Post\CustomersShippingDTO|\SDKGenerator\Runtime\Clear $shipping;
    public string $source {
        set {
            $this->assigning('source', $value);
            $this->source = $value;
        }
    }
    /**
     * Tax details about the customer.
     */
    public \StripeSDK\DTOs\V1\Customers\Post\CustomersTaxDTO $tax;
    /**
     * The customer's tax exemption. One of `none`, `exempt`, or `reverse`.
     */
    public \StripeSDK\Enums\TaxExempt\V1CustomersEnum $tax_exempt;
    /**
     * The customer's tax IDs.
     */
    public \StripeSDK\Collections\V1\Customers\Post\IdDataArray $tax_id_data;
    /**
     * ID of the test clock to attach to the customer.
     */
    public string $test_clock {
        set {
            $this->assigning('test_clock', $value);
            $this->test_clock = $value;
        }
    }
}
