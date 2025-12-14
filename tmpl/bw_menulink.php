<?php

/**
 * @package     Joomla.Plugin
 * @subpackage  Fields.BwMenulink
 *
 * @copyright   (C) 2025 Barclay.Works Ltd. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

defined('_JEXEC') or die;

/**
 * Layout variables
 * -----------------
 * @var   \stdClass  $field   The field object
 * @var   mixed      $value   The field value (URL string after processing)
 */

// The value has already been processed to a URL by onCustomFieldsPrepareField
if (empty($field->value)) {
    return;
}

// Output the URL - typically used by YOOtheme or other template builders
echo htmlspecialchars($field->value);
