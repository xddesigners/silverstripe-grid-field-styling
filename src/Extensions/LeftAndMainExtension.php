<?php

namespace XD\GridFieldStyling\Extensions;

use SilverStripe\Admin\LeftAndMain;
use SilverStripe\Core\Config\Config;
use SilverStripe\Core\Extension;
use SilverStripe\View\Requirements;

/**
 * Workaround to remove CMS Help Button
 *
 * @property LeftAndMain owner
 */
class LeftAndMainExtension extends Extension
{
    private static $grid_field_colors = [];

    public function onAfterInit()
    {
        $css = '';
        $colors = Config::inst()->get(static::class, 'grid_field_colors');
        foreach ($colors as $key => $value) {
            $css .= '.grid-field-cell--' . $key . '{color:' . $value .';} ';
            $css .= '.table tbody tr.grid-field-row--' . $key . '{background:' . $value .'25;}' . "\r\n";
            $css .= '.table tbody tr.grid-field-row--' . $key . ':hover{background:' . $value .'40;}' . "\r\n";
        }

        if (!empty($css)) {
            Requirements::customCSS($css);
        }
    }
}
