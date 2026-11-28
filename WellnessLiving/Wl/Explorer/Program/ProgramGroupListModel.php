<?php

namespace WellnessLiving\Wl\Explorer\Program;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Business\Promote\PromoteEnum;

/**
 * Gets what a business set for the programs of Explorer, for a list of locations.
 *
 * It is the raw data of the settings: for each location and program, whether the program is on, how the classes are filled,
 * A business
 * chooses a class, a day of the week and a time for a location, not single schedules, and every schedule of the location
 * that matches the choice is open to the program, those that exist and those made later. The visit value of the staff pay
 * is never given.
 *
 * @link namespace.Wl/Business/Promote/doc/explorer-programs-design.md
 *
 * @method WlModelRequest get() Gets the settings and the sets of schedules of the programs of the locations.  Accepts a list of location keys and, optionally, a program, and gives for each location and program the settings that the business made and, as classes, days of the week and start times, the sets of schedules that it chose. A schedule of the location, of a chosen class, on a chosen day, at a chosen time is open to the program. Without a program both are given.
 */
class ProgramGroupListModel extends WlModelAbstract
{
  /**
   * Keys of the locations to get the settings for. 
   *
   * @get get
   * @var string[]
   */
  public $a_location = [];

  /**
   * The settings and the sets of schedules of the programs, for each requested location.
   *
   * Keys are location keys, as it was requested:  Every requested
   * location has an entry. The value of an entry is a map of programs: its keys are the programs, as the values of the
   * cases of {@link PromoteEnum} (`FIT_PASSPORT` and `FIT_CIRCLE`, or only the program that was asked), and each value
   * has the structure of `ProgramGroupListEntity`, with the defaults of a program that has no settings yet.
   *
   * <dl>
   *   <dt>array<string, array<int, string[]>> `a_class`</dt>
   *   <dd>
   *     The sets of schedules that the business chose.
   * 
   * A map of classes: its keys are class keys (), and each value is a
   * map of days of the week: its keys are the days, `1` for Monday and `7` for Sunday, and each value is the list of
   * start times of that class on that day, as MySQL gives a time (`09:30:00`), in the time zone of the location, in
   * ascending order. Empty if the business chose nothing.
   *   </dd>
   * 
   *   <dt>int `i_spot`</dt>
   *   <dd>
   *     "Spots open per class": a count of spots, or a percent of the capacity of the class when
   * `5` by default.
   *   </dd>
   * 
   *   <dt>bool `is_active`</dt>
   *   <dd>Whether the program is on for the location. The settings stay when it is off.</dd>
   * 
   *   <dt>bool `is_fill_auto`</dt>
   *   <dd>
   *     `true` if the classes are filled automatically, so that any class with an open spot is offered up to the limit,
   * `false` if only the chosen sets are offered. `FitCircle` always uses the chosen sets. `true` by default.
   *   </dd>
   * 
   *   <dt>bool `is_member_free`</dt>
   *   <dd>
   *     Whether an existing member may join a `FitCircle` for free. It means nothing for `FitPassport Discovery Pass`.
   * `true` by default.
   *   </dd>
   * 
   *   <dt>bool `is_spot_percent`</dt>
   *   <dd>
   *     `true` if {@link \Wl\Explorer\Program\ProgramGroupListEntity::$i_spot} is a percent of the capacity of the class, `false` if it is a count
   * of spots.
   *   </dd>
   * </dl>
   * @get result
   * @var array<string, array<int, ProgramGroupListEntity>>
   */
  public $a_program = [];

  /**
   * Program to get the settings of. One of {@link PromoteEnum::FIT_PASSPORT} and {@link PromoteEnum::FIT_CIRCLE}, as a
   * value of the case. `0` to get both programs.
   *
   * @get get
   * @var int
   */
  public $id_promote = 0;
}

?>