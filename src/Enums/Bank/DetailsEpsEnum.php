<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Bank;

/**
 * The customer's bank. Should be one of `arzte_und_apotheker_bank`, `austrian_anadi_bank_ag`, `bank_austria`, `bankhaus_carl_spangler`, `bankhaus_schelhammer_und_schattera_ag`, `bawag_psk_ag`, `bks_bank_ag`, `brull_kallmus_bank_ag`, `btv_vier_lander_bank`, `capital_bank_grawe_gruppe_ag`, `deutsche_bank_ag`, `dolomitenbank`, `easybank_ag`, `erste_bank_und_sparkassen`, `hypo_alpeadriabank_international_ag`, `hypo_noe_lb_fur_niederosterreich_u_wien`, `hypo_oberosterreich_salzburg_steiermark`, `hypo_tirol_bank_ag`, `hypo_vorarlberg_bank_ag`, `hypo_bank_burgenland_aktiengesellschaft`, `marchfelder_bank`, `oberbank_ag`, `raiffeisen_bankengruppe_osterreich`, `schoellerbank_ag`, `sparda_bank_wien`, `volksbank_gruppe`, `volkskreditbank_ag`, or `vr_bank_braunau`.
 *
 * Used by:
 * - payment_method_details_eps.Bank
 * - payment_method_details_payment_record_eps.Bank
 * - payment_method_eps.Bank
 * - V1.PaymentIntents.Post.Payment_method_data.Eps.Bank
 * - V1.PaymentIntents.ByIntent.Post.Payment_method_data.Eps.Bank
 * - V1.PaymentIntents.ByIntent.Confirm.Post.Payment_method_data.Eps.Bank
 * - V1.PaymentMethods.Post.Eps.Bank
 * - V1.SetupIntents.Post.Payment_method_data.Eps.Bank
 * - V1.SetupIntents.ByIntent.Post.Payment_method_data.Eps.Bank
 * - V1.SetupIntents.ByIntent.Confirm.Post.Payment_method_data.Eps.Bank
 * - V1.TestHelpers.ConfirmationTokens.Post.Payment_method_data.Eps.Bank
 */
enum DetailsEpsEnum: string
{
    case ArzteUndApothekerBank = 'arzte_und_apotheker_bank';
    case AustrianAnadiBankAg = 'austrian_anadi_bank_ag';
    case BankAustria = 'bank_austria';
    case BankhausCarlSpangler = 'bankhaus_carl_spangler';
    case BankhausSchelhammerUndSchatteraAg = 'bankhaus_schelhammer_und_schattera_ag';
    case BawagPskAg = 'bawag_psk_ag';
    case BksBankAg = 'bks_bank_ag';
    case BrullKallmusBankAg = 'brull_kallmus_bank_ag';
    case BtvVierLanderBank = 'btv_vier_lander_bank';
    case CapitalBankGraweGruppeAg = 'capital_bank_grawe_gruppe_ag';
    case DeutscheBankAg = 'deutsche_bank_ag';
    case Dolomitenbank = 'dolomitenbank';
    case EasybankAg = 'easybank_ag';
    case ErsteBankUndSparkassen = 'erste_bank_und_sparkassen';
    case HypoAlpeadriabankInternationalAg = 'hypo_alpeadriabank_international_ag';
    case HypoBankBurgenlandAktiengesellschaft = 'hypo_bank_burgenland_aktiengesellschaft';
    case HypoNoeLbFurNiederosterreichUWien = 'hypo_noe_lb_fur_niederosterreich_u_wien';
    case HypoOberosterreichSalzburgSteiermark = 'hypo_oberosterreich_salzburg_steiermark';
    case HypoTirolBankAg = 'hypo_tirol_bank_ag';
    case HypoVorarlbergBankAg = 'hypo_vorarlberg_bank_ag';
    case MarchfelderBank = 'marchfelder_bank';
    case OberbankAg = 'oberbank_ag';
    case RaiffeisenBankengruppeOsterreich = 'raiffeisen_bankengruppe_osterreich';
    case SchoellerbankAg = 'schoellerbank_ag';
    case SpardaBankWien = 'sparda_bank_wien';
    case VolksbankGruppe = 'volksbank_gruppe';
    case VolkskreditbankAg = 'volkskreditbank_ag';
    case VrBankBraunau = 'vr_bank_braunau';
}
