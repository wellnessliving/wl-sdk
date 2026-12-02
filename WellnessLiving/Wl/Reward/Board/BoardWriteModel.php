<?php

namespace WellnessLiving\Wl\Reward\Board;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Creates, edits, turns on and off, and removes a custom leaderboard of a business.
 *
 * A custom leaderboard ranks the clients of the business by the points that they earned within the dates of the
 * leaderboard. The All-Time leaderboard of the business is not a custom leaderboard and is not changed here.
 *
 * @method WlModelRequest delete() Removes a custom leaderboard.  Removes the leaderboard and its titles in all the languages for good: a removed leaderboard can not be restored. The points of the clients are not changed.
 * @method WlModelRequest post() Creates a custom leaderboard, or changes an existing one.  Without the key of a leaderboard, a new leaderboard is created: the title and both dates are required, and the new leaderboard is turned on unless `is_active` says otherwise. With the key, only the sent fields are changed and the others keep their saved values, so the same call turns a leaderboard on or off by `is_active` alone. The title is saved in the language of the request. The first day of the leaderboard may not be later than its last day, whether the dates are sent or saved. Returns the leaderboard as it is saved.
 */
class BoardWriteModel extends WlModelAbstract
{
  /**
   * The leaderboard as it is saved: 
   *
   * <dl>
   *   <dt>string `dl_end`</dt>
   *   <dd>The last day of the leaderboard, a date in MySQL format, for example `2026-12-31`.</dd>
   * 
   *   <dt>string `dl_start`</dt>
   *   <dd>The first day of the leaderboard, a date in MySQL format, for example `2026-12-01`.</dd>
   * 
   *   <dt>bool `is_active`</dt>
   *   <dd>`true` if the clients see the leaderboard, `false` if it is turned off.</dd>
   * 
   *   <dt>bool `is_subtract`</dt>
   *   <dd>
   *     `true` if the points that the clients spent are subtracted from the points that they earned,
   * `false` if the earned points are shown as they are.
   *   </dd>
   * 
   *   <dt>string `k_reward_board`</dt>
   *   <dd>
   *     The key of the leaderboard: the key of the new one when a new leaderboard is created.
   * 
   *   </dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>
   *     The title of the leaderboard as plain text, in the language of the request, or in the nearest language that
   * the leaderboard has a title in. An empty string if the leaderboard has no title in any language.
   *   </dd>
   * </dl>
   * @post result
   * @var array
   */
  public $a_reward_board = [];

  /**
   * The last day of the leaderboard, a date in MySQL format, for example `2026-12-31`.
   *
   * Required when a new leaderboard is created. `null` keeps the saved date of an existing leaderboard.
   *
   * @post post
   * @var string|null
   */
  public $dl_end = null;

  /**
   * The first day of the leaderboard, a date in MySQL format, for example `2026-12-01`.
   *
   * Required when a new leaderboard is created. It may not be later than the last day. `null` keeps the saved date of
   * an existing leaderboard.
   *
   * @post post
   * @var string|null
   */
  public $dl_start = null;

  /**
   * `true` to show the leaderboard to the clients, `false` to turn it off.
   *
   * `null` keeps the saved value of an existing leaderboard; a new leaderboard is turned on.
   *
   * @post post
   * @var bool|null
   */
  public $is_active = null;

  /**
   * `true` to subtract the points that the clients spent from the points that they earned, `false` to show the
   * earned points as they are.
   *
   * `null` keeps the saved value of an existing leaderboard; a new leaderboard shows the earned points as they are.
   *
   * @post post
   * @var bool|null
   */
  public $is_subtract = null;

  /**
   * The key of the business of the leaderboard.
   *
   * @delete get
   * @post get
   * @var string
   */
  public $k_business = '';

  /**
   * The key of the leaderboard.
   *
   * `null` creates a new leaderboard (POST). Required to remove a leaderboard (DELETE).
   *
   * @delete get
   * @post get
   * @var string|null
   */
  public $k_reward_board = null;

  /**
   * The title of the leaderboard as plain text, saved in the language of the request.
   *
   * Required when a new leaderboard is created. `null` keeps the saved title of an existing leaderboard.
   *
   * @post post
   * @var string|null
   */
  public $text_title = null;
}

?>