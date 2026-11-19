<?php

namespace WellnessLiving\Wl\Appointment\Book\Block;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Lists the appointment add-ons that can be chosen for an appointment.
 *
 * @method WlModelRequest get() Lists the add-ons that can be chosen for an appointment.  An add-on is listed if it is linked to the appointment and its service is active and allows to be an add-on. The list is empty if the appointment does not allow add-ons. An add-on that is booked by staff only is not listed for a client. The list does not look at the age, the type and the group of the client: an add-on that the client is not eligible for is found later, when the client is known. The regular price of an add-on is given only if it is struck through, that is, Show Discount is on, the price of the add-on is fixed and Extra cost is lower.
 */
class AddonListModel extends WlModelAbstract
{
  /**
   * The add-ons that can be chosen for the appointment, in the order in which they are shown and run after the
   * appointment. Empty if the appointment has no add-ons.
   *
   * <dl>
   *   <dt>string `html_description`</dt>
   *   <dd>
   *     Description of the add-on service, as HTML that is ready to be shown, in the language of the current user. An
   * empty string if the add-on has no description.
   *   </dd>
   * 
   *   <dt>int `i_extra_time`</dt>
   *   <dd>Extra time that the add-on adds to the appointment, in minutes. `0` if the add-on takes no time of its own.</dd>
   * 
   *   <dt>string `k_service_addon`</dt>
   *   <dd>Key of the add-on service. </dd>
   * 
   *   <dt>string `m_extra_cost`</dt>
   *   <dd>Extra cost that the add-on adds to the price of the appointment.</dd>
   * 
   *   <dt>string|null `m_price_regular`</dt>
   *   <dd>
   *     The regular price of the add-on, shown struck through next to Extra cost. `null` if nothing is struck through.
   *   </dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>Title of the add-on.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_addon = [];

  /**
   * List of user keys to book appointments.
   * There may be empty values in this list, which means that this is a walk-in.
   *
   * @get get
   * @post get
   * @var string[]
   */
  public $a_uid = [];

  /**
   * Whether a staff member books for the client. `false` if the client books.
   *
   * @get get
   * @var bool
   */
  public $is_staff = false;

  /**
   * If `true`, the client is a walk-in. Otherwise, this will be `false`.
   *
   * @get get
   * @post get
   * @var bool
   */
  public $is_walk_in = false;

  /**
   * Location to show available appointment booking schedule.
   *
   * @get get,result
   * @post get
   * @var string
   */
  public $k_location = '0';

  /**
   * Key of the appointment for which the add-ons are chosen.
   *
   * @get get
   * @var string
   */
  public $k_service = '0';

  /**
   * The user key.
   *
   * This field is used if the client books for himself or for the relative.
   *
   * This field is incorrect to use for guest booking since in this case the client will be checked as a relative.
   *
   * In case of a group booking or a guest booking, the key of the client who is making the booking is set here.
   *
   * @get get
   * @post get
   * @var string
   */
  public $uid = '0';
}

?>