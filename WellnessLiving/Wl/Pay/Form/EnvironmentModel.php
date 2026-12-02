<?php

namespace WellnessLiving\Wl\Pay\Form;

use WellnessLiving\Core\Locale\LocaleSid;
use WellnessLiving\Core\a\ACardSystemSid;
use WellnessLiving\Thoth\PayProcessor\DirectConnect\Terminal\DirectConnectReaderModelSid;
use WellnessLiving\Thoth\PayProcessor\Nuvei\Terminal\NuveiTerminalTypeSid;
use WellnessLiving\Thoth\PayProcessor\StripeCom\Terminal\StripeReaderModelSid;
use WellnessLiving\Thoth\PayProcessor\StripeCom\Terminal\StripeTerminalTypeSid;
use WellnessLiving\Thoth\PayProcessor\Terminal\TerminalStatusSid;
use WellnessLiving\Thoth\PayProcessor\Terminal\TerminalTypeSid;
use WellnessLiving\Thoth\WlPay\Cordova\CordovaCcrDeviceSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Pay\Form\Surcharge\SurchargeTenderModel;
use WellnessLiving\Wl\WlPayMethodSid;
use WellnessLiving\Wl\WlPayProcessorSid;

/**
 * Gets information about payment environments.
 *
 * @deprecated Use {@link EnvironmentUserModel} instead.
 *
 * @method WlModelRequest get() Returns information about payment environment.  Called before rendering a payment form to determine which payment methods and card types are available for a given business and location, what surcharges apply, and how the form should behave (tip prompt, optional card save). This endpoint is deprecated; use {@link \Thoth\WlPay\Form\EnvironmentUserApi}  for new integrations.
 */
class EnvironmentModel extends WlModelAbstract
{
  /**
   * A list of supported bank card systems.
   * Keys refer to card types based on card numbers (see {@link ACardSystemSid}),
   * and values are IDs of card systems (one of {@link ACardSystemSid} constants).
   *
   * @get result
   * @var array
   */
  public $a_card_system;

  /**
   * A list of payment methods enabled for staff members.
   * The ID is one of {@link WlPayMethodSid} constants.
   * The value is always `true`.
   *
   * @get result
   * @var array
   */
  public $a_method_staff;

  /**
   * A list of all payment methods that can be used within this business.
   * This array is sorted in the order in which payment methods should be shown to the user.
   * Each element of the array has the following structure:
   *
   * <dl>
   *   <dt>int `id_pay_method`</dt>
   *   <dd>The ID of type of payment method. One of {@link WlPayMethodSid} constants.</dd>
   * 
   *   <dt>bool `is_client`</dt>
   *   <dd>
   *     Determines whether this method is available for clients. This field is only returned for custom payment methods.
   *   </dd>
   * 
   *   <dt>string|null `k_pay_method`</dt>
   *   <dd>
   *     The key of the custom payment method.
   * This will be `null` if this payment method isn't customized.
   * 
   *   </dd>
   * 
   *   <dt>string `s_method`</dt>
   *   <dd>The name of payment method. This field is only returned for custom payment methods.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_method_support;

  /**
   * The configuration array that's sent to mobile card reader plugin.
   * The structure of this array depends on the payment processor being used.
   * `null` when mobile card readers are not supported, or when actor has no access to them.
   *
   * Nuvei:
   * <dl>
   *   <dt>array `a_terminal_location`</dt>
   *   <dd>
   *     Terminal configuration keyed by location key.
   * 
   * Present only when at least one location has an active merchant configured.
   * Each value:
   *     <dl>
   *       <dt>array `a_terminal`</dt>
   *       <dd>
   *         Terminal lists grouped by connection type.
   * Both lists contain identical entries - the same terminal appears in both.
   *         <dl>
   *           <dt>array[] `a_terminal_elevate`</dt>
   *           <dd>
   *             Elevate-model terminals. Each element:
   *             <dl>
   *               <dt>bool `can_cancel_swipe_from_pos`</dt>
   *               <dd>Whether swipe can be cancelled from the POS terminal.</dd>
   * 
   *               <dt>int `id_model`</dt>
   *               <dd>Terminal model. One of {@link NuveiTerminalTypeSid} constants.</dd>
   * 
   *               <dt>int `id_status`</dt>
   *               <dd>Terminal status. One of {@link TerminalStatusSid} constants.</dd>
   * 
   *               <dt>int `id_type`</dt>
   *               <dd>Terminal type. One of {@link NuveiTerminalTypeSid} constants.</dd>
   * 
   *               <dt>string `k_terminal`</dt>
   *               <dd>Terminal key. </dd>
   * 
   *               <dt>string `text_id`</dt>
   *               <dd>Terminal ID assigned by the gateway.</dd>
   * 
   *               <dt>string `text_name`</dt>
   *               <dd>Human-readable terminal label.</dd>
   *             </dl>
   *           </dd>
   * 
   *           <dt>array[] `a_terminal_web`</dt>
   *           <dd>
   *             Ethernet terminals, plus one synthetic `MagTek` USB entry appended last when
   *
   * Each element:
   *             <dl>
   *               <dt>bool `can_cancel_swipe_from_pos`</dt>
   *               <dd>Whether swipe can be cancelled from the POS terminal.</dd>
   * 
   *               <dt>int|null `id_model`</dt>
   *               <dd>
   *                 Terminal model. One of {@link NuveiTerminalTypeSid} constants.
   * `null` for the synthetic `MagTek` USB entry.
   *               </dd>
   * 
   *               <dt>int `id_status`</dt>
   *               <dd>Terminal status. One of {@link TerminalStatusSid} constants.</dd>
   * 
   *               <dt>int `id_type`</dt>
   *               <dd>
   *                 Terminal type. One of {@link NuveiTerminalTypeSid} constants, or
   * {@link TerminalTypeSid::MAGTEK_USB} for the synthetic `MagTek` USB entry.
   *               </dd>
   * 
   *               <dt>string|null `k_terminal`</dt>
   *               <dd>
   *                 Terminal key. 
   * `null` for the synthetic `MagTek` USB entry.
   *               </dd>
   * 
   *               <dt>string|null `s_serial_number`</dt>
   *               <dd>Always `null`. Present only in the synthetic `MagTek` USB entry.</dd>
   * 
   *               <dt>string `text_id`</dt>
   *               <dd>Terminal ID assigned by the gateway, or `id_type_N` for the synthetic `MagTek` USB entry.</dd>
   * 
   *               <dt>string `text_name`</dt>
   *               <dd>Human-readable terminal label.</dd>
   *             </dl>
   *           </dd>
   *         </dl>
   *       </dd>
   * 
   *       <dt>string `text_location_name`</dt>
   *       <dd>Display name of the location.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>bool `can_cancel_swipe_from_pos`</dt>
   *   <dd>Whether card swipe can be cancelled from the POS terminal.</dd>
   * 
   *   <dt>bool `has_expire_date`</dt>
   *   <dd>Whether the card expiry date entry is required.</dd>
   * 
   *   <dt>bool `has_readers_selection`</dt>
   *   <dd>Whether the card reader selection UI is shown.</dd>
   * 
   *   <dt>bool `is_support_magtek`</dt>
   *   <dd>Whether `MagTek` USB reader is supported.</dd>
   * </dl>
   * 
   * StripeCom:
   * <dl>
   *   <dt>array `a_terminal_location`</dt>
   *   <dd>
   *     Terminal configuration keyed by location key.
   * 
   * Empty array if no terminals are configured.
   * Each value:
   *     <dl>
   *       <dt>array `a_terminal`</dt>
   *       <dd>
   *         Terminal lists grouped by connection type:
   *         <dl>
   *           <dt>array[] `a_terminal_elevate`</dt>
   *           <dd>
   *             Elevate-model terminals. Each element:
   *             <dl>
   *               <dt>bool `can_cancel_swipe_from_pos`</dt>
   *               <dd>Whether swipe can be cancelled from the POS terminal.</dd>
   * 
   *               <dt>int `id_model`</dt>
   *               <dd>
   *                 Terminal model. One of {@link StripeReaderModelSid} constants.
   *               </dd>
   * 
   *               <dt>int `id_status`</dt>
   *               <dd>Terminal status. One of {@link TerminalStatusSid} constants.</dd>
   * 
   *               <dt>string `k_terminal`</dt>
   *               <dd>Terminal key. </dd>
   * 
   *               <dt>string `s_serial_number`</dt>
   *               <dd>Terminal serial number.</dd>
   * 
   *               <dt>string `text_id`</dt>
   *               <dd>Terminal ID assigned by the gateway.</dd>
   * 
   *               <dt>string `text_name`</dt>
   *               <dd>Human-readable terminal label.</dd>
   *             </dl>
   *           </dd>
   * 
   *           <dt>array[] `a_terminal_web`</dt>
   *           <dd>
   *             Ethernet terminals. Each element:
   *             <dl>
   *               <dt>bool `can_cancel_swipe_from_pos`</dt>
   *               <dd>Whether swipe can be cancelled from the POS terminal.</dd>
   * 
   *               <dt>int `id_model`</dt>
   *               <dd>
   *                 Terminal model. One of {@link StripeReaderModelSid} constants.
   *               </dd>
   * 
   *               <dt>int `id_status`</dt>
   *               <dd>Terminal status. One of {@link TerminalStatusSid} constants.</dd>
   * 
   *               <dt>int `id_type`</dt>
   *               <dd>
   *                 Terminal type. One of {@link StripeTerminalTypeSid} constants.
   *               </dd>
   * 
   *               <dt>string `k_terminal`</dt>
   *               <dd>Terminal key. </dd>
   * 
   *               <dt>string `s_serial_number`</dt>
   *               <dd>Terminal serial number.</dd>
   * 
   *               <dt>string `text_id`</dt>
   *               <dd>Terminal ID assigned by the gateway.</dd>
   * 
   *               <dt>string `text_name`</dt>
   *               <dd>Human-readable terminal label.</dd>
   *             </dl>
   *           </dd>
   *         </dl>
   *       </dd>
   * 
   *       <dt>string `s_location_id`</dt>
   *       <dd>Stripe location ID assigned by the gateway.</dd>
   * 
   *       <dt>string `text_location_name`</dt>
   *       <dd>Display name of the location.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>bool `has_expire_date`</dt>
   *   <dd>Whether the card expiry date entry is required.</dd>
   * 
   *   <dt>bool `has_readers_selection`</dt>
   *   <dd>Whether the card reader selection UI is shown.</dd>
   * 
   *   <dt>bool `is_support_magtek`</dt>
   *   <dd>Whether `MagTek` USB reader is supported.</dd>
   * </dl>
   * 
   * DirectConnect:
   * <dl>
   *   <dt>array[] `a_terminal_location`</dt>
   *   <dd>
   *     Terminal configuration keyed by location key.
   * 
   * Empty array if no terminals are configured.
   * Each value:
   *     <dl>
   *       <dt>array[] `a_terminal`</dt>
   *       <dd>
   *         Terminal lists grouped by connection type:
   *         <dl>
   *           <dt>array[] `a_terminal_elevate`</dt>
   *           <dd>
   *             Elevate-model terminals. Each element:
   *             <dl>
   *               <dt>bool `can_cancel_swipe_from_pos`</dt>
   *               <dd>Whether swipe can be cancelled from the POS terminal.</dd>
   * 
   *               <dt>int `id_model`</dt>
   *               <dd>
   *                 Terminal model. One of {@link DirectConnectReaderModelSid} constants.
   *               </dd>
   * 
   *               <dt>int `id_status`</dt>
   *               <dd>Terminal status. One of {@link TerminalStatusSid} constants.</dd>
   * 
   *               <dt>string `k_terminal`</dt>
   *               <dd>Terminal key. </dd>
   * 
   *               <dt>string `s_serial_number`</dt>
   *               <dd>Terminal serial number.</dd>
   * 
   *               <dt>string `text_id`</dt>
   *               <dd>Terminal ID assigned by the gateway.</dd>
   * 
   *               <dt>string `text_name`</dt>
   *               <dd>Human-readable terminal label.</dd>
   *             </dl>
   *           </dd>
   * 
   *           <dt>array[] `a_terminal_web`</dt>
   *           <dd>
   *             Ethernet and USB terminals. Always includes one synthetic `MagTek` USB entry appended last.
   * Each element:
   *             <dl>
   *               <dt>bool `can_cancel_swipe_from_pos`</dt>
   *               <dd>Whether swipe can be cancelled from the POS terminal.</dd>
   * 
   *               <dt>int|null `id_model`</dt>
   *               <dd>
   *                 Terminal model. One of {@link DirectConnectReaderModelSid} constants.
   * `null` for the synthetic `MagTek` USB entry.
   *               </dd>
   * 
   *               <dt>int `id_status`</dt>
   *               <dd>Terminal status. One of {@link TerminalStatusSid} constants.</dd>
   * 
   *               <dt>int `id_type`</dt>
   *               <dd>Terminal type. One of {@link TerminalTypeSid} constants.</dd>
   * 
   *               <dt>string|null `k_terminal`</dt>
   *               <dd>
   *                 Terminal key. 
   * `null` for the synthetic `MagTek` USB entry.
   *               </dd>
   * 
   *               <dt>string|null `s_serial_number`</dt>
   *               <dd>Terminal serial number. `null` for the synthetic `MagTek` USB entry.</dd>
   * 
   *               <dt>string `text_id`</dt>
   *               <dd>Terminal ID assigned by the gateway, or `id_type_N` for the synthetic `MagTek` USB entry.</dd>
   * 
   *               <dt>string `text_name`</dt>
   *               <dd>Human-readable terminal label.</dd>
   *             </dl>
   *           </dd>
   *         </dl>
   *       </dd>
   * 
   *       <dt>string `text_location_name`</dt>
   *       <dd>Display name of the location.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>bool `can_cancel_swipe_from_pos`</dt>
   *   <dd>Whether card swipe can be cancelled from the POS terminal.</dd>
   * 
   *   <dt>bool `has_expire_date`</dt>
   *   <dd>Whether the card expiry date entry is required.</dd>
   * 
   *   <dt>bool `has_readers_selection`</dt>
   *   <dd>Whether the card reader selection UI is shown.</dd>
   * 
   *   <dt>int `id_device`</dt>
   *   <dd>Device type identifier. One of {@link CordovaCcrDeviceSid} constants.</dd>
   * 
   *   <dt>bool `is_support_magtek`</dt>
   *   <dd>Whether `MagTek` USB reader is supported.</dd>
   * </dl>
   * 
   * Nmi:
   * <dl>
   *   <dt>int `id_device`</dt>
   *   <dd>Device type identifier. One of {@link CordovaCcrDeviceSid} constants.</dd>
   * 
   *   <dt>string `s_key`</dt>
   *   <dd>NMI SDK key for the card reader plugin.</dd>
   * </dl>
   * @get result
   * @var array|null
   */
  public $a_mobile_config;

  /**
   * Represents information about payment processors.
   *
   * Keys are payment methods IDs, one of {@link WlPayMethodSid} constants.
   *
   * Value is the following array: 
   *
   * `null` if no processors are set up.
   *
   * <dl>
   *   <dt>array|null `a_public_keys`</dt>
   *   <dd>
   *     Public keys configured for this payment processor.
   * 
   * `null` if this payment processor does not support public keys.
   *     <dl>
   *       <dt>string|null `s_checkout`</dt>
   *       <dd>Checkout SDK public key. `null` if 3DS is disabled for this merchant.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>array|null `a_public_info`</dt>
   *   <dd>
   *     Public info configured for this payment processor.
   * 
   * `null` if this payment processor does not support public info.
   *     <dl>
   *       <dt>string `s_merchant_site`</dt>
   *       <dd>Merchant site identifier assigned by Nuvei.</dd>
   * 
   *       <dt>string `s_nuvei_id`</dt>
   *       <dd>Nuvei merchant identifier.</dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>bool `hide_save_source`</dt>
   *   <dd>Whether `save payment method` option should be hidden. `true` if hidden, `false` - otherwise.</dd>
   * 
   *   <dt>int `id_pay_processor`</dt>
   *   <dd>ID of the payment processor. One of {@link WlPayProcessorSid} constants.</dd>
   * 
   *   <dt>null|bool `is_enabled_3ds`</dt>
   *   <dd>
   *     `true` if 3DS should be performed, `false` if 3DS should not be performed. `null` if this is not defined for payment processor.
   * Only for {@link WlPayProcessorSid::NUVEI}
   *   </dd>
   * 
   *   <dt>bool|null `is_test`</dt>
   *   <dd>
   *     `true` if the merchant is in a test mode, `false` otherwise.
   * `null` if this is not defined for payment processor.
   *   </dd>
   * 
   *   <dt>string `k_business_merchant`</dt>
   *   <dd>Key of the business merchant. </dd>
   * </dl>
   * @get result
   * @var array[]|null
   */
  public $a_pay_processor = null;

  /**
   * Current local date in current location {@link EnvironmentModel::$k_location}
   * or business {@link EnvironmentModel::$k_business} if not set location.
   *
   * @get result
   * @var string
   */
  public $dl_now;

  /**
   * Surcharge amount for payment with card represented as a percent of transaction amount.
   *
   * This will be `null` if the percentage surcharge amount shouldn't be withdrawn.
   *
   * @get result
   * @var string|null
   */
  public $f_surcharge = null;

  /**
   * Surcharge amount for payment with ACH represented as a percent of transaction amount.
   *
   * This will be `null` if the percentage surcharge amount shouldn't be withdrawn.
   *
   * @get result
   * @var string|null
   */
  public $f_surcharge_ach = null;

  /**
   * The locale ID of the business.
   *
   * @get result
   * @var int|null
   * @see LocaleSid
   */
  public $id_locale;

  /**
   * `true` if clients can choose whether their banking and credit card information is saved at checkout,
   * `false` if this information is always saved.
   *
   * @get result
   * @var bool
   */
  public $is_save_optional = false;

  /**
   * Determines whether newly added payment sources should be saved. This will be `true` if payment sources should be saved,
   * `false` if otherwise.
   *
   * @get result
   * @var bool
   */
  public $is_save_source;

  /**
   * Whether a card-present (POS) source at this business can never carry a surcharge (SAL-1314, FR-007): the
   * business's processor implements the card-type contract and card-present surcharge is out of the rule's
   * scope for it. `false` on a build whose monolith part is not live yet, or whenever surcharges are not
   * configured for POS at all - both read the same as "nothing to suppress".
   *
   * The browser uses this to hide the surcharge row for a POS source outright, without calling
   * {@link SurchargeTenderModel}: a card-present decision never depends on the BIN or
   * the saved card, only on the business and the pay method.
   *
   * @get result
   * @var bool
   */
  public $is_surcharge_card_present_blocked = false;

  /**
   * Whether the business's ECOMMERCE processor implements the SAL-1314 card-type contract.
   *
   * `false` on a build whose monolith part is not live yet, same as a processor that never implements it.
   *
   * The browser uses this to decide whether it is worth calling
   * {@link SurchargeTenderModel} at all for a typed card number or a saved-card
   * switch - calling it when this is `false` would always get `is_allowed=true` back, so the hooks stay
   * inactive instead.
   *
   * @get result
   * @var bool
   */
  public $is_surcharge_tender_contract = false;

  /**
   * Whether tips are accepted.
   *
   * @get result
   * @var bool
   */
  public $is_tip = false;

  /**
   * The key of the business to retrieve payment information for.
   *
   * This will be `0` if not set yet.
   * An empty string or `null` if payments are performed with the WellnessLiving system merchant.
   *
   * @get get
   * @var string
   */
  public $k_business = '0';

  /**
   * The key of the currency to retrieve payment information for.
   *
   * @get get
   * @var string
   */
  public $k_currency = '0';

  /**
   * The key of the location to retrieve payment information for.
   *
   * This will be `0` if not set yet.
   *
   * @get get
   * @var string
   */
  public $k_location = '0';

  /**
   * Surcharge amount for payment with card represented as a fixed amount.
   *
   * This will be `null` if the fixed surcharge amount shouldn't be withdrawn.
   *
   * @get result
   * @var string|null
   */
  public $m_surcharge = null;

  /**
   * Surcharge amount for payment with ACH represented as a fixed amount.
   *
   * This will be `null` if the fixed surcharge amount shouldn't be withdrawn.
   *
   * @get result
   * @var string|null
   */
  public $m_surcharge_ach = null;

  /**
   * The disclosure that the payer sees at the checkout next to the surcharge line (SAL-1411).
   *
   * It is set only for a business that has the card surcharge on and is under the rule of the surcharge of Stripe (the
   * country of the business and the switch of the feature decide). An empty string for any other business and any other
   * processor: nothing is shown for them. The wording comes from WL-95032, which is not built, so for now it is a
   * placeholder text. It is a plain text, the widget escapes it.
   *
   * @get result
   * @var string
   */
  public $text_surcharge_disclosure = '';

  /**
   * The user ID to retrieve payment information for.
   *
   * `null` if not defined.
   *
   * @get get
   * @var string|null
   */
  public $uid_owner = null;
}

?>