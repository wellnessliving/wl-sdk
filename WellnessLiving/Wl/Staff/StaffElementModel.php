<?php

namespace WellnessLiving\Wl\Staff;

use WellnessLiving\Core\a\AGenderSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Business\BusinessModel;
use WellnessLiving\Wl\WlPrivilegeRoleSid;

/**
 * Can create or edit a staff member in a business.
 *
 * You can also use this endpoint to get information about a staff member's activity in another business when using
 * the {@link BusinessModel} endpoint.
 *
 * @method WlModelRequest post() Update or create staff.  Creates a new staff member or updates an existing one in the business. When creating, a new user account is provisioned if no matching email exists. When updating, the target staff member must already belong to the business. Role, location, contact details, employment dates, and custom profile fields can all be set in a single call.
 */
class StaffElementModel extends WlModelAbstract
{
  /**
   * The keys of the locations of the business whose classes are in the class attendance report email.
   *
   * Not used when the report covers all locations ({@link StaffElementModel::$is_attendance_location_all}) or only
   * the own classes of the staff member ({@link StaffElementModel::$is_attendance_own}). Otherwise at least one
   * location is required while the report is sent.
   *
   * `null` means to not change the current value of the field. A new staff member has no locations then.
   *
   * @post post
   * @var string[]|null
   */
  public $a_attendance_location = null;

  /**
   * The list of locations where the staff member works.
   *
   * `null` means to not change the current value of the field.
   *
   * @post post
   * @var string[]|null
   */
  public $a_location = null;

  /**
   * The appointment types that this call removed from the staff member in the business, because
   * {@link StaffElementModel::$is_appointment} was `false`.
   *
   * Empty if {@link StaffElementModel::$is_appointment} was not `false`, or if the staff member had no appointment
   * types in the business. Every element is one removed appointment type: 
   *
   * <dl>
   *   <dt>array[] `a_staff_period`</dt>
   *   <dd>
   *     The periods of the working hours of the staff member from which the appointment type was removed. Empty if
   * no period of the working hours named the appointment type. Every element is one period, as it is stored:
   *     <dl>
   *       <dt>string|null `dl_end`</dt>
   *       <dd>The last date of the period, for example `2026-12-31`. `null` if the period has no end date.</dd>
   * 
   *       <dt>string|null `dl_start`</dt>
   *       <dd>The first date of the period, for example `2026-01-01`. `null` if the period has no start date.</dd>
   * 
   *       <dt>string `dt_end_time`</dt>
   *       <dd>The end time of the period on its day, for example `18:00:00`.</dd>
   * 
   *       <dt>string `dt_start_time`</dt>
   *       <dd>The start time of the period on its day, for example `09:00:00`.</dd>
   * 
   *       <dt>int `i_day`</dt>
   *       <dd>The day of the week of the period: `1` is Monday, `7` is Sunday.</dd>
   * 
   *       <dt>string|null `k_location`</dt>
   *       <dd>
   *         The key of the location of the period. `null` if the period has no location.
   * 
   *       </dd>
   * 
   *       <dt>string `k_staff_period`</dt>
   *       <dd>The key of the period of the working hours.
   * </dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>string `k_service`</dt>
   *   <dd>The key of the appointment type.
   * </dd>
   * 
   *   <dt>string|null `k_staff_pay`</dt>
   *   <dd>
   *     The key of the pay rate that the staff member had for the appointment type. `null` if the staff member had
   * no pay rate for it.
   * 
   *   </dd>
   * </dl>
   * @post result
   * @var array[]
   */
  public $a_service_remove = [];

  /**
   * Employment end date.
   *
   * `null` means to not change the current value of the field.
   *
   * @post post
   * @var string|null
   */
  public $dl_end = null;

  /**
   * Employment start date.
   *
   * `null` means to not change the current value of the field.
   *
   * @post post
   * @var string|null
   */
  public $dl_start = null;

  /**
   * Gender of staff member. One of {@link AGenderSid} constants.
   *
   * `null` means to not change the current value of the field or set gender by default for new staff.
   *
   * @post post
   * @var int|null
   */
  public $id_gender = null;

  /**
   * ID of the default system role. One of {@link WlPrivilegeRoleSid}.
   *
   * `null` means to not change the current value of the field.
   *
   * @post post
   * @var int|null
   */
  public $id_role = null;

  /**
   * Whether the staff member is active in the business.
   *
   * `false` deactivates the staff member in the business, the same way as the profile page of the staff member does:
   * this is how a staff member is removed from the business. The end date of the employment becomes today, unless
   * {@link StaffElementModel::$dl_end} or the saved end date names a date. Unless the staff member is active in another
   * business, the staff member is also removed from the videos of the business. The deactivation is refused while the
   * staff member has upcoming events, classes, bookings of the classes or appointments in the business.
   *
   * `true` activates an inactive staff member again. The end date of the employment is cleared, whatever
   * {@link StaffElementModel::$dl_end} is. The activation is refused when the plan of the business allows no more
   * staff members.
   *
   * A change of the state is refused while the staff members of the business are imported. A refused change saves
   * nothing of the request. A new staff member is always active, so `false` is refused when a staff member is
   * created. A value equal to the current state changes nothing.
   *
   * `null` means to not change the current value of the field.
   *
   * @post post
   * @var bool|null
   */
  public $is_active = null;

  /**
   * Whether the staff member conducts appointments.
   *
   * `false` also removes the appointment types of the staff member in the business: their pay rates for these
   * appointment types, and these appointment types in the working hours of the staff member. The removed
   * appointment types are returned in {@link StaffElementModel::$a_service_remove}.
   *
   * If `null`, the current value of the field shouldn't be changed. A new staff member does not conduct
   * appointments then.
   *
   * @post post
   * @var bool|null
   */
  public $is_appointment = null;

  /**
   * Whether the class attendance report email covers the classes of all locations of the business.
   *
   * `false` limits the report to {@link StaffElementModel::$a_attendance_location}.
   *
   * `null` means to not change the current value of the field. A new staff member has `true` then.
   *
   * @post post
   * @var bool|null
   */
  public $is_attendance_location_all = null;

  /**
   * Whether the class attendance report email is sent to the staff member in the business.
   *
   * `true` requires the time {@link StaffElementModel::$tl_attendance}, sent now or stored before. `false` removes
   * the report of the business; the other fields of the report are not stored then.
   *
   * `null` means to not change the current value of the field. A new staff member gets no report then.
   *
   * @post post
   * @var bool|null
   */
  public $is_attendance_mail = null;

  /**
   * Whether the class attendance report email is about the classes of the next day. `false` if it is about the
   * classes of the day when it is sent.
   *
   * `null` means to not change the current value of the field. A new staff member has `false` then.
   *
   * @post post
   * @var bool|null
   */
  public $is_attendance_next = null;

  /**
   * Whether the class attendance report email covers only the classes that the staff member conducts.
   *
   * `null` means to not change the current value of the field. A new staff member has `false` then.
   *
   * @post post
   * @var bool|null
   */
  public $is_attendance_own = null;

  /**
   * Whether the staff member gets an email when a client books a session.
   *
   * The setting is the same in all businesses of the staff member. A staff member who works in another business
   * too may be changed only by this staff member or by an administrator of `WellnessLiving`.
   *
   * `null` means to not change the current value of the field. A new staff member has `false` then.
   *
   * @post post
   * @var bool|null
   */
  public $is_book_mail = null;

  /**
   * Whether the booking email is sent only for the sessions that the staff member conducts.
   *
   * The setting is the same in all businesses of the staff member. A staff member who works in another business
   * too may be changed only by this staff member or by an administrator of `WellnessLiving`.
   *
   * `null` means to not change the current value of the field. A new staff member has `false` then.
   *
   * @post post
   * @var bool|null
   */
  public $is_book_own = null;

  /**
   * Whether the staff member gets an email when a client cancels a session.
   *
   * The setting is the same in all businesses of the staff member. A staff member who works in another business
   * too may be changed only by this staff member or by an administrator of `WellnessLiving`.
   *
   * `null` means to not change the current value of the field. A new staff member has `false` then.
   *
   * @post post
   * @var bool|null
   */
  public $is_cancel_mail = null;

  /**
   * Whether the cancellation email is sent only for the sessions that the staff member conducts.
   *
   * The setting is the same in all businesses of the staff member. A staff member who works in another business
   * too may be changed only by this staff member or by an administrator of `WellnessLiving`.
   *
   * `null` means to not change the current value of the field. A new staff member has `false` then.
   *
   * @post post
   * @var bool|null
   */
  public $is_cancel_own = null;

  /**
   * Whether the staff member conducts classes.
   *
   * `false` is refused while the staff member has upcoming classes in the business.
   *
   * If `null`, the current value of the field shouldn't be changed. A new staff member does not conduct classes
   * then.
   *
   * @post post
   * @var bool|null
   */
  public $is_class = null;

  /**
   * Whether the staff is currently employed.
   *
   * `null` means to not change the current value of the field.
   *
   * @post post
   * @var bool|null
   */
  public $is_employ = null;

  /**
   * Whether the staff member conducts events.
   *
   * `false` is refused while the staff member has upcoming events in the business.
   *
   * If `null`, the current value of the field shouldn't be changed. A new staff member does not conduct events
   * then.
   *
   * @post post
   * @var bool|null
   */
  public $is_event = null;

  /**
   * Determines whether the staff member be shown on the directory site of the business.
   *
   * If `null`, the current value of the field shouldn't be changed.
   *
   * @post post
   * @var bool|null
   */
  public $is_microsite = null;

  /**
   * Whether the staff member has own settings of the notification emails.
   *
   * The setting is the same in all businesses of the staff member. A staff member who works in another business
   * too may be changed only by this staff member or by an administrator of `WellnessLiving`.
   *
   * `null` means to not change the current value of the field. A new staff member has `false` then.
   *
   * @post post
   * @var bool|null
   */
  public $is_notification_custom = null;

  /**
   * Whether password set is disabled. `true` - if the email is associated to a client profile which has a password set,
   *   `false` - otherwise.
   *
   * @post post
   * @var bool
   */
  public $is_password_set_disable = false;

  /**
   * Whether the staff member gets an email when a client leaves a review.
   *
   * The setting is the same in all businesses of the staff member. A staff member who works in another business
   * too may be changed only by this staff member or by an administrator of `WellnessLiving`.
   *
   * `null` means to not change the current value of the field. A new staff member has `false` then.
   *
   * @post post
   * @var bool|null
   */
  public $is_review_mail = null;

  /**
   * Whether the staff member gets an email about a sale.
   *
   * The setting is the same in all businesses of the staff member. A staff member who works in another business
   * too may be changed only by this staff member or by an administrator of `WellnessLiving`.
   *
   * `null` means to not change the current value of the field. A new staff member has `false` then.
   *
   * @post post
   * @var bool|null
   */
  public $is_sale_mail = null;

  /**
   * Whether the staff member can to sign in.
   *
   * @post post
   * @var bool
   */
  public $is_uid = true;

  /**
   * The key of the business in which the staff member is being created or edited.
   * This field is required.
   *
   * @post post
   * @var string
   */
  public $k_business = '';

  /**
   * Business role key.
   *
   * `null` if not set.
   *
   * @post post
   * @var string|null
   */
  public $k_business_role = null;

  /**
   * City key.
   *
   * `null` means to not change the current value of the field.
   *
   * @post post
   * @var string|null
   */
  public $k_city = null;

  /**
   * Home location key.
   *
   * `null` if not set.
   *
   * @post post
   * @var string|null
   */
  public $k_location = null;

  /**
   * The key of the staff member resolved and used internally by this API.
   *
   * This property is populated from {@link StaffElementModel::$uid_staff} in {@link \Wl\Staff\StaffElementApi::post()} and
   * returned in API result for compatibility.
   *
   * Passing `k_staff` in request payload is not supported and causes an error.
   *
   * @post get,result
   * @var string|null
   */
  public $k_staff = null;

  /**
   * Address.
   *
   * `null` means to not change the current value of the field.
   *
   * @post post
   * @var string|null
   */
  public $text_address = null;

  /**
   * Staff biography.
   *
   * `null` means to not change the current value of the field.
   *
   * @post post
   * @var string|null
   */
  public $text_biography = null;

  /**
   * Custom city title.
   *
   * `null` means to not change the current value of the field or `k_city` is specified.
   *
   * @post post
   * @var string|null
   */
  public $text_city = null;

  /**
   * The staff member's email address.
   * This field is required when creating a new staff member.
   *
   * If `null`, the current value of the field shouldn't be changed.
   *
   * @post post
   * @var string|null
   */
  public $text_email = null;

  /**
   * The staff member's first name.
   * This field is required when creating a new staff member.
   *
   * If `null`, the current value of the field shouldn't be changed.
   *
   * @post post
   * @var string|null
   */
  public $text_first_name = null;

  /**
   * The staff member's last name.
   *
   * If `null`, the current value of the field shouldn't be changed.
   *
   * @post post
   * @var string|null
   */
  public $text_last_name = null;

  /**
   * The password.
   *
   * A sent password must be equal to {@link StaffElementModel::$text_password_confirm} and follow the password rules
   * (the length and the required characters).
   *
   * `null` if neither this field nor {@link StaffElementModel::$text_password_confirm} is sent. When a staff member
   * is created with a new email, the staff member is created without a password: a staff member who can sign in
   * ({@link StaffElementModel::$is_uid}) sets the password later through the password reset. Otherwise the current
   * password isn't changed.
   *
   * @post post
   * @var string|null
   */
  public $text_password = null;

  /**
   * Confirmation of the password.
   *
   * Must be equal to {@link StaffElementModel::$text_password}.
   *
   * `null` if neither this field nor {@link StaffElementModel::$text_password} is sent. When a staff member is
   * created with a new email, the staff member is created without a password: a staff member who can sign in
   * ({@link StaffElementModel::$is_uid}) sets the password later through the password reset. Otherwise the current
   * password isn't changed.
   *
   * @post post
   * @var string|null
   */
  public $text_password_confirm = null;

  /**
   * Home phone.
   *
   * `null` means to not change the current value of the field.
   *
   * @post post
   * @var string|null
   */
  public $text_phone_home = null;

  /**
   * Cell phone.
   *
   * `null` means to not change the current value of the field.
   *
   * @post post
   * @var string|null
   */
  public $text_phone_mobile = null;

  /**
   * The staff member's job title.
   *
   * If `null`, the current value of the field shouldn't be changed.
   *
   * @post post
   * @var string|null
   */
  public $text_position = null;

  /**
   * The staff member's job title.
   *
   * If `null`, the current value of the field shouldn't be changed.
   *
   * @post post
   * @var string|null
   */
  public $text_postal = null;

  /**
   * The time of the day when the class attendance report email is sent, local in the business, in the form
   * `HH:MM:SS`, for example `18:30:00`.
   *
   * A time from `12:00:00` sends the next report on the day of the save, an earlier time on the next day.
   *
   * `null` means to not change the current value of the field.
   *
   * @post post
   * @var string|null
   */
  public $tl_attendance = null;

  /**
   * User key of a staff member.
   *
   * In the request: the staff member to update. `null` to create a new staff member.
   * In the result: the user key of the saved staff member. It is returned after every successful save, for a
   * new staff member too.
   *
   * The value of the request is normalized into {@link StaffElementModel::$k_staff} in
   *
   * @post post,result
   * @var string|null
   */
  public $uid_staff = null;
}

?>