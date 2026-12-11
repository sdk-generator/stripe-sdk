<?php

declare(strict_types=1);

namespace StripeSDK\Bodies\Form\V1\TestHelpers\Issuing\Settlements;

final class Post extends \SDKGenerator\Runtime\FormBody
{
    protected const array SERIALIZATION = [
        'expand' => 'nested',
    ];

    public const array REQUIRED_FIELDS = [
        'bin',
        'clearing_date',
        'currency',
        'net_total_amount',
    ];

    protected const array VALIDATION = [
        'bin' => [
            'maxLength' => 5000,
        ],
        'network_settlement_identifier' => [
            'maxLength' => 5000,
        ],
    ];

    /**
     * The Bank Identification Number reflecting this settlement record.
     */
    public string $bin {
        set {
            $this->assigning('bin', $value);
            $this->bin = $value;
        }
    }
    /**
     * The date that the transactions are cleared and posted to user's accounts.
     */
    public int $clearing_date;
    /**
     * Three-letter [ISO currency code](https://www.iso.org/iso-4217-currency-codes.html), in lowercase. Must be a [supported currency](https://stripe.com/docs/currencies).
     * Format: currency
     */
    public string $currency;
    /**
     * Specifies which fields in the response should be expanded.
     */
    public \StripeSDK\Collections\StringMaxLength5000Array $expand;
    /**
     * The total interchange received as reimbursement for the transactions.
     */
    public int $interchange_fees_amount;
    /**
     * The total net amount required to settle with the network.
     */
    public int $net_total_amount;
    /**
     * The card network for this settlement. One of ["visa", "maestro", "mastercard"]
     */
    public \StripeSDK\Enums\Network\IssuingSettlementsEnum $network;
    /**
     * The Settlement Identification Number assigned by the network.
     */
    public string $network_settlement_identifier {
        set {
            $this->assigning('network_settlement_identifier', $value);
            $this->network_settlement_identifier = $value;
        }
    }
    /**
     * The total transaction amount reflected in this settlement.
     */
    public int $transaction_amount;
    /**
     * The total number of transactions reflected in this settlement.
     */
    public int $transaction_count;
}
