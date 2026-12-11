<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\Setup;

/**
 * SetupAttemptPaymentMethodDetails
 */
final class AttemptPaymentMethodDetails extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'type',
    ];

    protected const array VALIDATION = [
        'type' => [
            'maxLength' => 5000,
        ],
    ];

    public \stdClass $acss_debit;
    public \stdClass $amazon_pay;
    public \stdClass $au_becs_debit;
    public \stdClass $bacs_debit;
    public \StripeSDK\DTOs\Setup\AttemptPaymentMethodDetailsBancontact $bancontact;
    public \StripeSDK\DTOs\Setup\AttemptPaymentMethodDetailsBlik $blik;
    public \stdClass $boleto;
    public \StripeSDK\DTOs\Setup\AttemptPaymentMethodDetailsCard $card;
    public \StripeSDK\DTOs\Setup\AttemptPaymentMethodDetailsCardPresent $card_present;
    public \stdClass $cashapp;
    public \StripeSDK\DTOs\Setup\AttemptPaymentMethodDetailsIdeal $ideal;
    public \stdClass $kakao_pay;
    public \stdClass $klarna;
    public \stdClass $kr_card;
    public \stdClass $link;
    public \StripeSDK\DTOs\Setup\AttemptPaymentMethodDetailsNaverPay $naver_pay;
    public \stdClass $nz_bank_account;
    public \stdClass $paypal;
    public \stdClass $payto;
    public \StripeSDK\DTOs\Setup\AttemptPaymentMethodDetailsPix $pix;
    public \stdClass $revolut_pay;
    public \stdClass $satispay;
    public \stdClass $sepa_debit;
    public \StripeSDK\DTOs\Setup\AttemptPaymentMethodDetailsSofort $sofort;
    public \stdClass $twint;
    /**
     * The type of the payment method used in the SetupIntent (e.g., `card`). An additional hash is included on `payment_method_details` with a name matching this value. It contains confirmation-specific information for the payment method.
     */
    public string $type {
        set {
            $this->assigning('type', $value);
            $this->type = $value;
        }
    }
    public \stdClass $upi;
    public \stdClass $us_bank_account;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'bancontact' => $value instanceof \stdClass ? $this->bancontact = new \StripeSDK\DTOs\Setup\AttemptPaymentMethodDetailsBancontact($value) : parent::assignMember($name, $value),
            'blik' => $value instanceof \stdClass ? $this->blik = new \StripeSDK\DTOs\Setup\AttemptPaymentMethodDetailsBlik($value) : parent::assignMember($name, $value),
            'card' => $value instanceof \stdClass ? $this->card = new \StripeSDK\DTOs\Setup\AttemptPaymentMethodDetailsCard($value) : parent::assignMember($name, $value),
            'card_present' => $value instanceof \stdClass ? $this->card_present = new \StripeSDK\DTOs\Setup\AttemptPaymentMethodDetailsCardPresent($value) : parent::assignMember($name, $value),
            'ideal' => $value instanceof \stdClass ? $this->ideal = new \StripeSDK\DTOs\Setup\AttemptPaymentMethodDetailsIdeal($value) : parent::assignMember($name, $value),
            'naver_pay' => $value instanceof \stdClass ? $this->naver_pay = new \StripeSDK\DTOs\Setup\AttemptPaymentMethodDetailsNaverPay($value) : parent::assignMember($name, $value),
            'pix' => $value instanceof \stdClass ? $this->pix = new \StripeSDK\DTOs\Setup\AttemptPaymentMethodDetailsPix($value) : parent::assignMember($name, $value),
            'sofort' => $value instanceof \stdClass ? $this->sofort = new \StripeSDK\DTOs\Setup\AttemptPaymentMethodDetailsSofort($value) : parent::assignMember($name, $value),
            'type' => is_string($value) ? $this->type = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
