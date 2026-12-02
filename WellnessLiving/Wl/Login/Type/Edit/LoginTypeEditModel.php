<?php

namespace WellnessLiving\Wl\Login\Type\Edit;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Login\Type\ClientTypeSid;
use WellnessLiving\Wl\Login\Type\Discount\DiscountSid;
use WellnessLiving\Wl\Login\Type\ShapeSid;

/**
 * Reads, creates, changes and deletes one client type of a business: a pass holder type or a member type.
 *
 * A client type has a title, a description, an icon (a letter on a shape of two colors), the priority of its clients
 * on a wait list, the visibility of the type to its clients, and the discounts that its clients get.
 * The user needs access to the business and the privilege to manage client types.
 *
 * @method WlModelRequest delete() Deletes a client type with its discounts.  A system type is not deleted, and neither is a type that is set to a client.
 * @method WlModelRequest get() Gets a client type.  Returns the title, the description, the icon, the flags and the discounts of the type. The answer can be sent back to {@link \Wl\Login\Type\Edit\LoginTypeEditApi::put()} as it is.
 * @method WlModelRequest post() Creates a client type.  Creates a pass holder type or a member type with the given title, description, icon, flags and discounts. The title, the letter, the shape and the colors of the icon are required. The new type is shown at the top of the list of the types of its kind. Returns the key of the new type.
 * @method WlModelRequest put() Changes a client type.  Changes the fields that the request gives, and keeps the stored values of the fields that it does not give. The discounts are replaced only when the request gives them. The kind of the type is not changed. System types may be changed too.
 */
class LoginTypeEditModel extends WlModelAbstract
{
  /**
   * Discounts that the clients of the type get.
   *
   * Every element has the following structure: 
   *
   * In a request of {@link \Wl\Login\Type\Edit\LoginTypeEditApi::put()}, `null` (not sent) keeps the stored discounts, and an empty list
   * removes all of them. In a request of {@link \Wl\Login\Type\Edit\LoginTypeEditApi::post()}, `null` creates the type without
   * discounts.
   *
   * <dl>
   *   <dt>string `f_discount`</dt>
   *   <dd>
   *     Value of the discount: a percent, more than `0` and not more than `100`, if `is_percent` is `true`; an
   * amount of money, more than `0`, otherwise.
   *   </dd>
   * 
   *   <dt>int `id_login_type_discount`</dt>
   *   <dd>
   *     Category of purchases that the discount applies to. One of {@link DiscountSid} constants.
   *   </dd>
   * 
   *   <dt>bool `is_percent`</dt>
   *   <dd>`true` if `f_discount` is a percent, `false` if it is an amount of money.</dd>
   * 
   *   <dt>string `k_id`</dt>
   *   <dd>
   *     Key of the item of the category that the discount applies to. `0` applies the discount to all the items
   * of the category.
   * 
   *   </dd>
   * </dl>
   * @get result
   * @post post
   * @put post
   * @var array[]|null
   */
  public $a_discount = null;

  /**
   * Kind of the client type.
   *
   * The kind of an existing
   * type is never changed.
   *
   * @get result
   * @post post
   * @var int|null
   * @see ClientTypeSid
   */
  public $id_client_type = null;

  /**
   * Shape of the icon of the type.
   *
   * In a request of {@link \Wl\Login\Type\Edit\LoginTypeEditApi::put()},
   * `null` (not sent) keeps the stored shape.
   *
   * @get result
   * @post post
   * @put post
   * @var int|null
   * @see ShapeSid
   */
  public $id_login_type_shape = null;

  /**
   * `true` if the clients of the type see their type in their profile, `false` otherwise.
   *
   * In a request of
   *
   * @get result
   * @post post
   * @put post
   * @var bool|null
   */
  public $is_client_visible = null;

  /**
   * `true` if the clients of the type have priority over the other clients when they are promoted from a wait
   * list, `false` otherwise.
   *
   * In a request of
   *
   * @get result
   * @post post
   * @put post
   * @var bool|null
   */
  public $is_waitlist = null;

  /**
   * Key of the business of the client type.
   *
   * @delete get
   * @get get
   * @post get
   * @put get
   * @var string
   */
  public $k_business = '';

  /**
   * Key of the client type.
   *
   * @delete get
   * @get get
   * @post result
   * @put get
   * @var string
   */
  public $k_login_type = '';

  /**
   * Color of the shape of the icon, a hexadecimal color: `ff8800`.
   *
   * A request may give the color with `#` in front: `#ff8800`. Required in a request of
   * In a request of {@link \Wl\Login\Type\Edit\LoginTypeEditApi::put()}, `null` (not sent) keeps the
   * stored color.
   *
   * @get result
   * @post post
   * @put post
   * @var string|null
   */
  public $s_color_background = null;

  /**
   * Color of the letter of the icon, a hexadecimal color: `000000`.
   *
   * A request may give the color with `#` in front: `#000000`. Required in a request of
   * In a request of {@link \Wl\Login\Type\Edit\LoginTypeEditApi::put()}, `null` (not sent) keeps the
   * stored color.
   *
   * @get result
   * @post post
   * @put post
   * @var string|null
   */
  public $s_color_foreground = null;

  /**
   * Description of the type, up to 2048 characters.
   *
   * In a request
   *
   * @get result
   * @post post
   * @put post
   * @var string|null
   */
  public $text_description = null;

  /**
   * Letter in the icon of the type: exactly one character.
   *
   * In a request of {@link \Wl\Login\Type\Edit\LoginTypeEditApi::put()},
   * `null` (not sent) keeps the stored letter.
   *
   * @get result
   * @post post
   * @put post
   * @var string|null
   */
  public $text_letter = null;

  /**
   * Title of the type, from 1 to 256 characters.
   *
   * In a request of {@link \Wl\Login\Type\Edit\LoginTypeEditApi::put()},
   * `null` (not sent) keeps the stored title.
   *
   * @get result
   * @post post
   * @put post
   * @var string|null
   */
  public $text_title = null;
}

?>