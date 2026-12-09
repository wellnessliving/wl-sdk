<?php

namespace WellnessLiving\Wl\Member\Progress\Config;

use WellnessLiving\Core\a\ADateWeekSid;
use WellnessLiving\Core\a\ADurationSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Reads and saves the Progress Log settings of a business.
 *
 * The settings decide whether clients add their own measurements, whether they must add updates and how often,
 * and whether staff must verify the measurements of clients.
 *
 * @method WlModelRequest get() Returns the Progress Log settings of a business.  The caller must be a staff member of the business with the privilege to manage the Progress Log settings. A business that has never saved its settings gets the defaults: an update every day, nothing required.
 * @method WlModelRequest post() Saves the Progress Log settings of a business.  Only the settings that are sent are changed, the others keep their stored values, with one exception: a setting that works only together with another one is cleared when that one is switched off or changed. So {@link \Wl\Member\Progress\Config\ConfigApi::$i_day_prior} is cleared when {@link \Wl\Member\Progress\Config\ConfigApi::$is_require} becomes `false`, {@link \Wl\Member\Progress\Config\ConfigApi::$is_staff} when {@link \Wl\Member\Progress\Config\ConfigApi::$is_client} becomes `false`, and the day of the week and of the month when {@link \Wl\Member\Progress\Config\ConfigApi::$id_duration} changes. Such a setting is not saved either when it is sent while the other one is off.  The settings are checked together after the change, and nothing is saved when any of them is wrong. The result holds all the settings as they are saved.
 */
class ConfigModel extends WlModelAbstract
{
  /**
   * Day of the month on which a period starts, from `1` to `31`.
   *
   * It is used only when {@link ConfigModel::$id_duration} is {@link ADurationSid::MONTH} and
   * {@link ConfigModel::$id_date_month} is {@link MonthDateSid::SPECIFIC}. In the result it is `null` in the other
   * cases.
   *
   * @get result
   * @post post,result
   * @var int|null
   */
  public $i_day_month = null;

  /**
   * Number of days before the due date of a required update in which an update of a client already counts.
   *
   * `0` means that an update counts only from the due date. It is used only when {@link ConfigModel::$is_require}
   * is `true`, and the result is `0` when it is `false`.
   *
   * Not `null` in the result.
   *
   * @get result
   * @post post,result
   * @var int|null
   */
  public $i_day_prior = null;

  /**
   * Number of periods of {@link ConfigModel::$id_duration} between two required updates, from `1` to `31`.
   *
   * Not `null` in the result.
   *
   * @get result
   * @post post,result
   * @var int|null
   */
  public $i_duration = null;

  /**
   * Day of the month on which a period starts.
   *
   * It is used only when {@link ConfigModel::$id_duration} is {@link ADurationSid::MONTH}. In the result it is `null`
   * in the other cases, and when it is not set.
   *
   * @get result
   * @post post,result
   * @var int|null
   * @see MonthDateSid
   */
  public $id_date_month = null;

  /**
   * Day of the week on which a period starts.
   *
   * It is used only when {@link ConfigModel::$id_duration} is {@link ADurationSid::WEEK}, and is required then: a
   * weekly period without it is refused. In the result it is `null` in the other cases.
   *
   * @get result
   * @post post,result
   * @var int|null
   * @see ADateWeekSid
   */
  public $id_date_week = null;

  /**
   * Period between two required updates: a day, a week or a month.
   *
   * Not `null` in the result.
   *
   * @get result
   * @post post,result
   * @var int|null
   * @see ADurationSid::DAY
   * @see ADurationSid::MONTH
   * @see ADurationSid::WEEK
   */
  public $id_duration = null;

  /**
   * `true` if clients can add their own measurements, `false` otherwise.
   *
   * Not `null` in the result.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_client = null;

  /**
   * `true` if clients must add updates, `false` otherwise.
   *
   * Not `null` in the result.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_require = null;

  /**
   * `true` if staff must verify the measurements that clients add, `false` otherwise.
   *
   * It works only when {@link ConfigModel::$is_client} is `true`: the result is `false` when clients cannot add
   * measurements, also when `true` was sent.
   *
   * Not `null` in the result.
   *
   * @get result
   * @post post,result
   * @var bool|null
   */
  public $is_staff = null;

  /**
   * Key of the business whose settings are read or saved.
   *
   * @get get
   * @post get
   * @var string
   */
  public $k_business = '';
}

?>