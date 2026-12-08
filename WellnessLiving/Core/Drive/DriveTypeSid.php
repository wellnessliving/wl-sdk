<?php

namespace WellnessLiving\Core\Drive;

/**
 * List of image types.
 */
class DriveTypeSid
{
  /**
   * Bmp image.
   */
  const BMP = 4;

  /**
   * Gif image.
   */
  const GIF = 1;

  /**
   * Jpeg image.
   */
  const JPEG = 2;

  /**
   * Png image.
   */
  const PNG = 3;

  /**
   * Svg image.
   *
   * A file of this type is stored only when a save asks for it by the parameter `can_svg_image`.
   */
  const SVG = 5;
}

?>