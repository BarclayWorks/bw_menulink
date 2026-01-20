<?php

/**
 * @package     Joomla.Plugin
 * @subpackage  Fields.BwMenulink
 *
 * @copyright   (C) 2025 Barclay.Works Ltd. All rights reserved.
 * @license     GNU General Public License version 2 or later
 */

namespace Bw\Plugin\Fields\BwMenulink\Field;

use Joomla\CMS\Form\Field\MenuitemField;
use Joomla\CMS\Factory;
use Joomla\Database\ParameterType;

defined('_JEXEC') or die;

/**
 * Menu Link Field
 *
 * Extends MenuitemField to store the URL instead of just the Itemid.
 * When a menu item is selected, we look up its link and append &Itemid=X.
 */
class MenulinkField extends MenuitemField
{
    /**
     * The form field type.
     *
     * @var string
     */
    public $type = 'Menulink';

    /**
     * Method to get the field input markup.
     *
     * Uses parent's menuitem display but stores URL via filter.
     *
     * @return  string  The field input markup.
     */
    protected function getInput()
    {
        // If we have a stored URL value, we need to extract the Itemid
        // to display the correct selection in the dropdown
        if (!empty($this->value) && !is_numeric($this->value)) {
            // Value is a URL, extract Itemid
            if (preg_match('/[?&]Itemid=(\d+)/', $this->value, $matches)) {
                $this->value = $matches[1];
            }
        }

        return parent::getInput();
    }

    /**
     * Post-process the field value after form filtering.
     *
     * Converts Itemid to full URL with menu item's link.
     *
     * @param   mixed     $value  The value to process.
     * @param   string    $group  The field group.
     * @param   Registry  $input  The input registry.
     *
     * @return  mixed   The processed value (URL string).
     */
    public function postProcess($value, $group = null, ?\Joomla\Registry\Registry $input = null)
    {
        // If empty or not numeric, return empty string
        if (empty($value) || !is_numeric($value)) {
            return '';
        }

        $itemId = (int) $value;

        // Look up the menu item's link from the database
        $db = Factory::getDbo();
        $query = $db->createQuery()
            ->select($db->quoteName('link'))
            ->from($db->quoteName('#__menu'))
            ->where($db->quoteName('id') . ' = :itemId')
            ->bind(':itemId', $itemId, ParameterType::INTEGER);

        $db->setQuery($query);
        $link = $db->loadResult();

        if (empty($link)) {
            // Menu item not found, just return with Itemid
            return 'index.php?Itemid=' . $itemId;
        }

        // Append Itemid to the link
        $separator = (strpos($link, '?') !== false) ? '&' : '?';
        return $link . $separator . 'Itemid=' . $itemId;
    }
}
