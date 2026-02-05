<?php

/**
 * @package     Joomla.Plugin
 * @subpackage  Fields.BwMenulink
 *
 * @copyright   (C) 2025 Barclay.Works Ltd. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Bw\Plugin\Fields\BwMenulink\Extension;

use Joomla\CMS\Form\Form;
use Joomla\CMS\Router\Route;
use Joomla\Component\Fields\Administrator\Plugin\FieldsPlugin;

defined('_JEXEC') or die;

/**
 * Menu Link Field Plugin
 *
 * Provides a custom field for selecting a Joomla menu item.
 * Stores the Itemid and outputs the SEF URL.
 */
final class Bwmenulink extends FieldsPlugin
{
    /**
     * Transforms the field into a DOM XML element and appends it as a child on the given parent.
     *
     * Uses Joomla's built-in menuitem field type for the selector.
     *
     * @param   \stdClass    $field   The field.
     * @param   \DOMElement  $parent  The field node parent.
     * @param   Form         $form    The form.
     *
     * @return  \DOMElement|null
     */
    public function onCustomFieldsPrepareDom($field, \DOMElement $parent, Form $form)
    {
        // Check if this field type is one we handle
        if (!$this->isTypeSupported($field->type)) {
            return null;
        }

        // Create the form field node using our custom menulink field type
        $node = $parent->appendChild(new \DOMElement('field'));
        $node->setAttribute('name', $field->name);
        $node->setAttribute('type', 'menulink');
        $node->setAttribute('label', $field->label);
        $node->setAttribute('description', $field->description);

        // Get field parameters
        $params = $field->fieldparams;

        // Menu type filter (optional - limit to specific menu)
        $menuType = $params->get('menu_type', '');
        if ($menuType) {
            $node->setAttribute('menu_type', $menuType);
        }

        // Only show published menu items
        $node->setAttribute('published', '1');

        // Client ID (0 = site, 1 = admin)
        $node->setAttribute('client_id', '0');

        // Add empty "- Select -" option so no default is pre-selected
        $node->setAttribute('select', 'true');

        // Set required if specified
        if ($field->required) {
            $node->setAttribute('required', 'true');
        }

        // Add empty "- Select -" option so users can leave unselected
        $option = $node->appendChild(new \DOMElement('option', '- Select Menu Item -'));
        $option->setAttribute('value', '');

        return $node;
    }

    /**
     * Prepares the field value for display.
     *
     * The stored value is already a URL (non-SEF with Itemid).
     * Convert to SEF if required.
     *
     * @param   string     $context  The context.
     * @param   \stdclass  $item     The item.
     * @param   \stdclass  $field    The field.
     *
     * @return  string|null
     */
    public function onCustomFieldsPrepareField($context, $item, $field)
    {
        // Check if the field should be processed by us
        if (!$this->isTypeSupported($field->type)) {
            return null;
        }

        // Get the stored value (now a URL string)
        $storedUrl = $field->rawvalue;

        if (empty($storedUrl)) {
            $field->value = '';
            return '';
        }

        // Get field parameters
        $params = $field->fieldparams;
        $outputFormat = $params->get('output_format', 'sef');

        // Strip tag filter if configured
        $stripTags = (bool) $params->get('strip_tag_filter', false);
        if ($stripTags) {
            $storedUrl = preg_replace('/[&?]filter_tag=[^&]*/', '', $storedUrl);
            $storedUrl = str_replace('?&', '?', $storedUrl);
            $storedUrl = rtrim($storedUrl, '?&');
        }

        // Generate URL based on output format
        if ($outputFormat === 'raw') {
            // Return non-SEF URL as stored
            $url = $storedUrl;
        } else {
            // Return SEF URL (default)
            $url = Route::_($storedUrl, false);
        }

        // Set the value on the field object for YOOtheme/template builders
        $field->value = $url;

        return $url;
    }
}
