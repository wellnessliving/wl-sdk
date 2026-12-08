<?php

namespace WellnessLiving\Wl\Staff;

use WellnessLiving\Core\a\AGenderSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\WlPrivilegeRoleSid;

/**
 * Gets the information of a staff member in a business.
 *
 * The result holds every field that {@link StaffElementModel} writes, under the same name, except the password. A
 * `POST` to {@link StaffElementModel} of the values that this endpoint returns changes nothing.
 *
 * @method WlModelRequest get() Gets the information of a staff member in a business.  The caller must be allowed to edit the staff member in the business. The business must be active and not removed, and the user must be a staff member of the business.
 */
class StaffElementInfoModel extends WlModelAbstract
{
  /**
   * The keys of the locations whose classes are in the class attendance report email.
   *
   * Empty if the report is not sent, or if it is sent for all locations
   * ({@link StaffElementInfoModel::$is_attendance_location_all}) or only for the own classes of the staff member
   * ({@link StaffElementInfoModel::$is_attendance_own}).
   *
   * @get result
   * @var string[]
   */
  public $a_attendance_location = [];

  /**
   * The sorted keys of the locations of the business where the staff member works. Removed locations are left out.
   *
   * @get result
   * @var string[]
   */
  public $a_location = [];

  /**
   * The employment end date, local in the business, for example `2026-12-31`.
   *
   * `null` if the staff member is employed.
   *
   * @get result
   * @var string|null
   */
  public $dl_end = null;

  /**
   * The employment start date, local in the business, for example `2026-01-01`.
   *
   * `null` if the start date is not set.
   *
   * @get result
   * @var string|null
   */
  public $dl_start = null;

  /**
   * The gender of the staff member. One of {@link AGenderSid} constants.
   *
   * `null` if the gender is not set.
   *
   * @get result
   * @var int|null
   */
  public $id_gender = null;

  /**
   * The system role of the staff member in the business. One of {@link WlPrivilegeRoleSid} constants.
   *
   * `null` if the staff member has no role, or has a role of the business made from no system role.
   *
   * @get result
   * @var int|null
   */
  public $id_role = null;

  /**
   * Whether the staff member conducts appointments in the business.
   *
   * @get result
   * @var bool
   */
  public $is_appointment = false;

  /**
   * Whether the class attendance report email covers the classes of all locations of the business.
   *
   * `true` if the report is not sent.
   *
   * @get result
   * @var bool
   */
  public $is_attendance_location_all = true;

  /**
   * Whether the class attendance report email is sent to the staff member in the business.
   *
   * @get result
   * @var bool
   */
  public $is_attendance_mail = false;

  /**
   * Whether the class attendance report email is about the classes of the next day. `false` if it is about the
   * classes of the day when it is sent.
   *
   * @get result
   * @var bool
   */
  public $is_attendance_next = false;

  /**
   * Whether the class attendance report email covers only the classes that the staff member conducts.
   *
   * @get result
   * @var bool
   */
  public $is_attendance_own = false;

  /**
   * Whether the staff member gets an email when a client books a session.
   *
   * The setting is the same in all businesses of the staff member.
   *
   * @get result
   * @var bool
   */
  public $is_book_mail = false;

  /**
   * Whether the booking email is sent only for the sessions that the staff member conducts.
   *
   * The setting is the same in all businesses of the staff member.
   *
   * @get result
   * @var bool
   */
  public $is_book_own = false;

  /**
   * Whether the staff member gets an email when a client cancels a session.
   *
   * The setting is the same in all businesses of the staff member.
   *
   * @get result
   * @var bool
   */
  public $is_cancel_mail = false;

  /**
   * Whether the cancellation email is sent only for the sessions that the staff member conducts.
   *
   * The setting is the same in all businesses of the staff member.
   *
   * @get result
   * @var bool
   */
  public $is_cancel_own = false;

  /**
   * Whether the staff member conducts classes in the business.
   *
   * @get result
   * @var bool
   */
  public $is_class = false;

  /**
   * Whether the staff member is currently employed: the employment end date is not set.
   *
   * @get result
   * @var bool
   */
  public $is_employ = false;

  /**
   * Whether the staff member conducts events in the business.
   *
   * @get result
   * @var bool
   */
  public $is_event = false;

  /**
   * Whether the staff member is shown on the directory site of the business.
   *
   * @get result
   * @var bool
   */
  public $is_microsite = false;

  /**
   * Whether the staff member has own settings of the notification emails.
   *
   * The setting is the same in all businesses of the staff member.
   *
   * @get result
   * @var bool
   */
  public $is_notification_custom = false;

  /**
   * Whether the staff member gets an email when a client leaves a review.
   *
   * The setting is the same in all businesses of the staff member.
   *
   * @get result
   * @var bool
   */
  public $is_review_mail = false;

  /**
   * Whether the staff member gets an email about a sale.
   *
   * The setting is the same in all businesses of the staff member.
   *
   * @get result
   * @var bool
   */
  public $is_sale_mail = false;

  /**
   * Whether the staff member can sign in.
   *
   * @get result
   * @var bool
   */
  public $is_uid = false;

  /**
   * The key of the business.
   *
   * @get get
   * @var string
   */
  public $k_business = '';

  /**
   * The key of the role of the business that the staff member has.
   *
   * `null` if the staff member has no role of the business.
   *
   * @get result
   * @var string|null
   */
  public $k_business_role = null;

  /**
   * The key of the city.
   *
   * `null` if the city is not set.
   *
   * @get result
   * @var string|null
   */
  public $k_city = null;

  /**
   * The key of the home location.
   *
   * `null` if the home location is not set.
   *
   * @get result
   * @var string|null
   */
  public $k_location = null;

  /**
   * The address.
   *
   * @get result
   * @var string
   */
  public $text_address = '';

  /**
   * The biography.
   *
   * @get result
   * @var string
   */
  public $text_biography = '';

  /**
   * The title of a city that is not in the list of the cities.
   *
   * `null` if {@link StaffElementInfoModel::$k_city} is set or the title is empty.
   *
   * @get result
   * @var string|null
   */
  public $text_city = null;

  /**
   * The email of the staff member.
   *
   * `null` if the staff member has no email.
   *
   * @get result
   * @var string|null
   */
  public $text_email = null;

  /**
   * The first name.
   *
   * @get result
   * @var string
   */
  public $text_first_name = '';

  /**
   * The last name.
   *
   * @get result
   * @var string
   */
  public $text_last_name = '';

  /**
   * The home phone.
   *
   * @get result
   * @var string
   */
  public $text_phone_home = '';

  /**
   * The cell phone.
   *
   * @get result
   * @var string
   */
  public $text_phone_mobile = '';

  /**
   * The job title.
   *
   * @get result
   * @var string
   */
  public $text_position = '';

  /**
   * The postal code.
   *
   * @get result
   * @var string
   */
  public $text_postal = '';

  /**
   * The time of the day when the class attendance report email is sent, local in the business, in the form
   * `HH:MM:SS`, for example `18:30:00`.
   *
   * `null` if the report is not sent.
   *
   * @get result
   * @var string|null
   */
  public $tl_attendance = null;

  /**
   * The user key of the staff member.
   *
   * @get get
   * @var string
   */
  public $uid_staff = '';
}

?>