<?php

namespace WellnessLiving\Wl\Skin\Edit;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\RsSkinSid;

/**
 * Reads and edits a widget skin of a business, for the staff members of that business.
 *
 * The checks and the effects are the ones of the skin editor of the back office. The skin of the Achieve app is not
 * edited here.
 *
 * @method WlModelRequest get() Gets the editable values of a widget skin of the business.  Returns the type of the skin, every element of the skin with its stored value under the key that {@link \Wl\Skin\Edit\SkinEditApi::post()} takes, and the stored name, custom LESS, location, redirect and thank-you text. The staff members who may view or edit the widgets of the business have access.
 * @method WlModelRequest post() Saves a widget skin of the business.  Saves the sent values of the skin elements and the sent name, custom LESS, location, redirect and thank-you text. Everything that is not sent keeps its stored value. A value that the type of the skin does not have is refused. Fires the effects of the skin editor of the back office, and logs the change. The staff members who may edit the widgets of the business have access.
 */
class SkinEditModel extends WlModelAbstract
{
  /**
   * The values of the skin elements.
   *
   * A key is the name of a skin value and the name of its element, separated by `/`: `filter-show/show_combo`. A
   * value is the value of that element, a string.
   *
   * To save, send
   * only the elements to change: the elements that are not sent keep their values. `null` on
   *
   * @get result
   * @post post
   * @var array<string, string>|null
   */
  public $a_field = null;

  /**
   * Type of the skin. One of {@link RsSkinSid} constants.
   *
   * @get result
   * @var int|null
   */
  public $id_skin = null;

  /**
   * Whether the redirect after the form is made in the same tab: `true` in the same tab, `false` in a new one.
   *
   * Only for a skin that redirects after the form, the skin of the lead capture widget. `null` on
   *
   * @get result
   * @post post
   * @var bool|null
   */
  public $is_redirect_self = null;

  /**
   * Key of the business of the skin.
   *
   * @get get
   * @post get
   * @var string
   */
  public $k_business = '';

  /**
   * Key of the location of the skin. The location belongs to the business of the skin.
   *
   * On
   * Not
   * for the skin of the lead capture widget.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $k_location = null;

  /**
   * Key of the skin.
   *
   * @get get
   * @post get
   * @var string
   */
  public $k_skin = '';

  /**
   * Custom LESS of the skin. At most 131072 bytes, and `@import` is not allowed.
   *
   * Only for a skin whose LESS may be edited.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $s_less = null;

  /**
   * Name of the skin. Not blank, at most 32 characters.
   *
   * Only for a skin whose name may be edited.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $s_skin = null;

  /**
   * Thank-you text shown after the form.
   *
   * Only for a skin with a thank-you text, the skin of the lead capture widget. A blank text is the default text.
   * A text longer than the limit of the skin, 250 characters for the lead capture widget, is refused when the skin
   * does not redirect, and is not kept when it does. At most 65535 characters are accepted. An empty string in the
   * `null` on {@link \Wl\Skin\Edit\SkinEditApi::post()} keeps the
   * stored text.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $text_confirmation = null;

  /**
   * URL of the redirect after the form, at most 65535 characters. An empty string for no redirect.
   *
   * Only for a skin that redirects after the form, the skin of the lead capture widget. `null` on
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $url_redirect = null;
}

?>