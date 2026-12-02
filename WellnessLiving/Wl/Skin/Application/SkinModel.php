<?php

namespace WellnessLiving\Wl\Skin\Application;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Retrieves customized skin settings for the client view.
 *
 * @method WlModelRequest delete() Reset customisation form of client application.  Resets the Achieve app customization skin to default values for the given business. If billing is required for the reset, a confirmation flag must be provided, and a customization fee may be scheduled.
 * @method WlModelRequest get() Returns the application customisation skin data for the given business.  Returns the full set of White Label Achieve app customization settings (colors, logos, fonts, and other branding options) for the given business, along with a flag indicating whether the business account has an active paid customization subscription.
 * @method WlModelRequest post() Saves the given values of the client application skin of the business.  Changes the given elements of the White Label Achieve app customization of the business and keeps the other elements as they are. The answer is the answer of {@link \Wl\Skin\Application\SkinApi::get()}, except that {@link \Wl\Skin\Application\SkinApi::$a_skin} is the skin of the business just saved.  The values of the sign-in screen and the URLs of the application in the stores may be changed by a `WellnessLiving` administrator only. Images are not saved here: they are uploaded by their own APIs.  Where the business has a White Label plan and the URLs of its application in both stores are set, a change of the name, the icon or the splash screen of the application bills the customization fee. Such a change is refused unless {@link \Wl\Skin\Application\SkinApi::$is_billing_confirm} is `true`; the error names the fee.
 */
class SkinModel extends WlModelAbstract
{
  /**
   * Values of the skin elements to save.
   *
   * A key is the name of a skin value and the name of its element, separated by `/`:
   * `general-header-background/color`. A value is the new value of that element, a string. The elements that are
   * not given keep their values. 
   *
   * Images are not accepted here: they are uploaded by their own APIs. The values of the sign-in screen (`login-*`)
   * and the URLs of the application in the stores (`published-achieve-*`) may be changed by a `WellnessLiving`
   * administrator only.
   *
   * @post post
   * @var array
   */
  public $a_field;

  /**
   * Skin information.
   *
   * For a save, the skin of the business just saved.
   *
   * @get result
   * @post result
   * @var array
   */
  public $a_skin;

  /**
   * Determines current business account contains amount for the application customisation.
   *
   * @get result
   * @post result
   * @var bool
   */
  public $has_pay;

  /**
   * Whether customization billing is confirmed.
   *
   * `true` to finish the reset or the save even if customization fee will be billed.
   * `false` if customization fee should be required for confirmation.
   *
   * @delete get
   * @post get
   * @var bool
   */
  public $is_billing_confirm;

  /**
   * The business key.
   *
   * @delete get
   * @get get
   * @post get
   * @var string
   */
  public $k_business = '0';

  /**
   * Name of the link to default application skin.
   *
   * @delete result
   * @get result
   * @post result
   * @var string
   */
  public $s_link;
}

?>