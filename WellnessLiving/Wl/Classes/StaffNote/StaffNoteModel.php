<?php

namespace WellnessLiving\Wl\Classes\StaffNote;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Staff note of a class session, as the staff sees and changes it on the attendance list.
 *
 * @method WlModelRequest delete() Drops the note of a session.  Deletes only the note of the session, an emptied one too, so that the session shows the note of its schedule or of its class again. The schedule, its note and the default note of the class do not change. A session without a note of its own is left as it is. Requires permission to edit sessions and attendance access. Returns the note that the session shows after the change, in the same fields as {@link \Wl\Classes\StaffNote\StaffNoteApi::get()}.
 * @method WlModelRequest get() Returns the note a session shows.  Requires attendance access to the business and location. An own note, including an empty one, takes precedence over the live class default. Notes are never available through client attendance tokens.
 * @method WlModelRequest post() Saves the note of a session.  Requires permission to edit sessions and attendance access. Accepts up to 600 visible Unicode characters. Clearing an existing note saves an empty override; changing the class default does not replace that override.
 */
class StaffNoteModel extends WlModelAbstract
{
  /**
   * Whether the user can change the note.
   *
   * @delete result
   * @get result
   * @post result
   * @var bool
   */
  public $can_edit = false;

  /**
   * Start of the session, UTC, MySQL format.
   *
   * @delete get
   * @get get
   * @post get
   * @var string
   */
  public $dtu_date = '';

  /**
   * HTML of the note the session shows.
   *
   * On POST it is the note to save, as the editor produced it. On return it is the clean saved note.
   *
   * A longer HTML is refused before the sanitizer reads it, because the limit of the text, 600 characters, is checked
   * only after the cleaning. 16383 characters of 4 bytes of UTF-8 each fill the `blob` column of the note.
   *
   * @delete result
   * @get result
   * @post post,result
   * @var string
   */
  public $html_note = '';

  /**
   * Where the shown note comes from. One of {@link StaffNoteLayerEnum} values.
   *
   * @delete result
   * @get result
   * @post result
   * @var int
   */
  public $id_layer = 0;

  /**
   * Where the session takes its note from without a note of its own. One of {@link StaffNoteLayerEnum} values:
   * `SCHEDULE`, `CLASS_DEFAULT` or `NONE`. It equals `id_layer` when the session has no note of its own.
   *
   * @delete result
   * @get result
   * @post result
   * @var int
   */
  public $id_layer_fallback = 0;

  /**
   * Business key. 
   *
   * @delete get
   * @get get
   * @post get
   * @var string
   */
  public $k_business = '';

  /**
   * Key of the session schedule. 
   *
   * @delete get
   * @get get
   * @post get
   * @var string
   */
  public $k_class_period = '';
}

?>