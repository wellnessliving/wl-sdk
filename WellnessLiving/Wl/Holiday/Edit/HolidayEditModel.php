<?php

namespace WellnessLiving\Wl\Holiday\Edit;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\RsMailCopySid;

/**
 * Creates, edits and removes a closed day of a business or of one of its locations.
 *
 * A closed day cancels the visits of the clients to the classes, the events and the appointments of its dates, and
 * may inform the clients about the cancellation.
 *
 * @method WlModelRequest delete() Removes a closed day.  Removes the closed day of the business. The visits that the closed day canceled stay canceled.
 * @method WlModelRequest get() Returns a closed day.  Returns the dates, the title, the scale and the classes, the events and the services of the closed day, and the default texts that inform the clients about the cancellation of their visits. Without the key of a closed day returns the values of a new closed day: today, for the whole business, cancelling all the classes, the events and the services.
 * @method WlModelRequest post() Creates or edits a closed day.  Creates a new closed day of the business when no key of a closed day is sent, and edits the closed day otherwise. An edit changes only the fields that are sent and keeps the stored values of the others. The saving cancels the visits of the dates of the closed day and informs the clients of {@link \Wl\Holiday\Edit\HolidayEditApi::$a_inform_client} in the ways that are switched on. Returns the key of the saved closed day in the field {@link \Wl\Holiday\Edit\HolidayEditApi::$k_holiday_save}.
 */
class HolidayEditModel extends WlModelAbstract
{
  /**
   * The classes that the closed day cancels, a list of keys. Taken into account only when
   * {@link HolidayEditModel::$is_all_class} is `false`.
   *
   * For {@link \Wl\Holiday\Edit\HolidayEditApi::post()} a sent list replaces
   * the stored one, and sets {@link HolidayEditModel::$is_all_class} to `false` when that field is not sent. `null`
   * keeps the stored list of an edited closed day, and gives a new closed day an empty one.
   *
   * @get result
   * @post post
   * @var string[]|null
   */
  public $a_class = null;

  /**
   * The events that the closed day cancels, a list of keys. Taken into account only when
   * {@link HolidayEditModel::$is_all_event} is `false`.
   *
   * For {@link \Wl\Holiday\Edit\HolidayEditApi::post()} a sent list replaces
   * the stored one, and sets {@link HolidayEditModel::$is_all_event} to `false` when that field is not sent. `null`
   * keeps the stored list of an edited closed day, and gives a new closed day an empty one.
   *
   * @get result
   * @post post
   * @var string[]|null
   */
  public $a_event = null;

  /**
   * The clients to inform about the cancellation of their visits, a list of keys of users.
   *
   * Each client must be one of the clients whose visits the closed day cancels, as {@link HolidayAffectModel} lists
   * them. When every way to inform ({@link HolidayEditModel::$is_inform_mail}, {@link HolidayEditModel::$is_inform_push},
   * {@link HolidayEditModel::$is_inform_sms}) is switched off, nobody is informed. When a way to inform is switched on,
   * only the clients of the list are informed; `null` informs every client whose visit the closed day cancels, and an
   * empty list is refused.
   *
   * @get result
   * @post post
   * @var string[]|null
   */
  public $a_inform_client = null;

  /**
   * The services that the closed day cancels, a list of keys. Taken into account only when
   * {@link HolidayEditModel::$is_all_service} is `false`.
   *
   * For {@link \Wl\Holiday\Edit\HolidayEditApi::post()} a sent list replaces
   * the stored one, and sets {@link HolidayEditModel::$is_all_service} to `false` when that field is not sent. `null`
   * keeps the stored list of an edited closed day, and gives a new closed day an empty one.
   *
   * @get result
   * @post post
   * @var string[]|null
   */
  public $a_service = null;

  /**
   * The last date of the closed day, in the time zone of its location or, for the whole business, of the business.
   * For example `2026-12-31`.
   *
   * `null` keeps
   * the stored date of an edited closed day.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $dl_end = null;

  /**
   * The first date of the closed day, in the time zone of its location or, for the whole business, of the
   * business. For example `2026-12-24`.
   *
   * `null` keeps
   * the stored date of an edited closed day.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $dl_start = null;

  /**
   * The HTML of the email that informs the clients, at most 1048576 bytes.
   *
   * `null`
   * uses that default text. Required not to be empty when {@link HolidayEditModel::$is_inform_mail} is `true`.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $html_mail = null;

  /**
   * The kind of the copy of the email that informs the clients, sent to the address of the business: one of
   * {@link RsMailCopySid} constants, or `0` for no copy.
   *
   * `null` sends no copy.
   *
   * @get result
   * @post post
   * @var int|null
   */
  public $id_mail_copy_business = null;

  /**
   * Whether the closed day cancels all the classes.
   *
   * `true` cancels all the classes, `false` only the ones of {@link HolidayEditModel::$a_class}.
   *
   * For {@link \Wl\Holiday\Edit\HolidayEditApi::post()}, `null` keeps the stored value of an edited closed day, or sets `false` when
   * {@link HolidayEditModel::$a_class} is sent. For a new closed day `null` means `true` unless
   * {@link HolidayEditModel::$a_class} is sent.
   *
   * @get result
   * @post post
   * @var bool|null
   */
  public $is_all_class = null;

  /**
   * Whether the closed day cancels all the events.
   *
   * `true` cancels all the events, `false` only the ones of {@link HolidayEditModel::$a_event}.
   *
   * For {@link \Wl\Holiday\Edit\HolidayEditApi::post()}, `null` keeps the stored value of an edited closed day, or sets `false` when
   * {@link HolidayEditModel::$a_event} is sent. For a new closed day `null` means `true` unless
   * {@link HolidayEditModel::$a_event} is sent.
   *
   * @get result
   * @post post
   * @var bool|null
   */
  public $is_all_event = null;

  /**
   * Whether the closed day cancels all the services.
   *
   * `true` cancels all the services, `false` only the ones of {@link HolidayEditModel::$a_service}.
   *
   * For {@link \Wl\Holiday\Edit\HolidayEditApi::post()}, `null` keeps the stored value of an edited closed day, or sets `false` when
   * {@link HolidayEditModel::$a_service} is sent. For a new closed day `null` means `true` unless
   * {@link HolidayEditModel::$a_service} is sent.
   *
   * @get result
   * @post post
   * @var bool|null
   */
  public $is_all_service = null;

  /**
   * Whether the closed day closes the whole business, all of its locations.
   *
   * `true` closes the whole business: {@link HolidayEditModel::$k_location} must not be sent then. `false` closes one
   * location: the sent {@link HolidayEditModel::$k_location}, or the stored location of an edited closed day.
   *
   * For {@link \Wl\Holiday\Edit\HolidayEditApi::post()}, `null` keeps the scale of an edited closed day, and closes the whole
   * business by a new closed day unless {@link HolidayEditModel::$k_location} is sent. Only the staff that may manage
   * all the locations may close a whole business that has several locations.
   *
   * @get result
   * @post post
   * @var bool|null
   */
  public $is_business_scale = null;

  /**
   * Whether the clients of {@link HolidayEditModel::$a_inform_client} are informed by email.
   *
   * `null` does not inform by email.
   *
   * @get result
   * @post post
   * @var bool|null
   */
  public $is_inform_mail = null;

  /**
   * Whether the clients of {@link HolidayEditModel::$a_inform_client} are informed by a push notification.
   *
   * `null` does not inform by a push notification.
   *
   * @get result
   * @post post
   * @var bool|null
   */
  public $is_inform_push = null;

  /**
   * Whether the clients of {@link HolidayEditModel::$a_inform_client} are informed by SMS.
   *
   * `null` does not inform by SMS.
   *
   * @get result
   * @post post
   * @var bool|null
   */
  public $is_inform_sms = null;

  /**
   * The key of the business of the closed day.
   *
   * @delete get
   * @get get
   * @post get
   * @var string
   */
  public $k_business = '';

  /**
   * The key of the closed day to show, to edit or to remove.
   *
   * `null` for {@link \Wl\Holiday\Edit\HolidayEditApi::get()} returns the values of a new closed day, and for
   *
   * @delete get
   * @get get
   * @post get
   * @var string|null
   */
  public $k_holiday = null;

  /**
   * The key of the saved closed day: the key of the new closed day when a closed day is created.
   *
   * @post result
   * @var string|null
   */
  public $k_holiday_save = null;

  /**
   * The key of the location that the closed day closes.
   *
   * For
   * {@link \Wl\Holiday\Edit\HolidayEditApi::post()}, `null` or an empty string means that the location is not sent; see
   * {@link HolidayEditModel::$is_business_scale}.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $k_location = null;

  /**
   * The addresses that receive the copy of the email that informs the clients, separated by commas, at most 65535
   * bytes.
   *
   * `null` means an empty string.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $text_business_mail = null;

  /**
   * The name of the sender of the email that informs the clients, at most 65535 bytes.
   *
   * `null` means an empty string: the name of the business.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $text_business_name = null;

  /**
   * The address for the replies to the email that informs the clients, at most 65535 bytes.
   *
   * `null` means an empty string.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $text_business_reply = null;

  /**
   * The name of the campaign that tracks the email that informs the clients, at most 1024 bytes.
   *
   * `null` means an empty string: no campaign.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $text_campaign = null;

  /**
   * The plain text of the email that informs the clients, at most 1048576 bytes.
   *
   * `null`
   * uses that default text. Required not to be empty when {@link HolidayEditModel::$is_inform_mail} is `true`.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $text_mail = null;

  /**
   * The subject of the email that informs the clients, at most 65535 bytes.
   *
   * `null` uses that default subject.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $text_mail_subject = null;

  /**
   * The text of the push notification that informs the clients, at most 65535 bytes.
   *
   * `null` uses that default text. Required not to be empty when {@link HolidayEditModel::$is_inform_push} is `true`.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $text_push = null;

  /**
   * The text of the SMS that informs the clients, at most 65535 bytes.
   *
   * `null`
   * uses that default text. Required not to be empty when {@link HolidayEditModel::$is_inform_sms} is `true`.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $text_sms = null;

  /**
   * The title of the closed day, at most 1024 characters. The spaces at its start and at its end are removed.
   *
   * Required to create a closed day.
   * `null` keeps the stored title of an edited closed day.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $text_title = null;
}

?>