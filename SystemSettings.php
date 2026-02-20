<?php

/**
 * Matomo - free/libre analytics platform
 *
 * @link    https://matomo.org
 * @license https://www.gnu.org/licenses/gpl-3.0.html GPL v3 or later
 */

namespace Piwik\Plugins\DashboardTextBoxes;

use Piwik\Piwik;
use Piwik\Settings\FieldConfig;
use Piwik\Settings\Plugin\SystemSetting;
use Piwik\Validators\CharacterLength;

class SystemSettings extends \Piwik\Settings\Plugin\SystemSettings
{
    private const BOX_COUNT = 6;

    /** @var SystemSetting[] */
    public $titles = [];

    /** @var SystemSetting[] */
    public $contents = [];

    protected function init()
    {
        for ($box = 1; $box <= self::BOX_COUNT; $box++) {
            $this->titles[$box] = $this->makeSetting('title' . $box, '', FieldConfig::TYPE_STRING, function (FieldConfig $field) use ($box) {
                $field->title = Piwik::translate('DashboardTextBoxes_TitleLabel', $box);
                $field->uiControl = FieldConfig::UI_CONTROL_TEXT;
                $field->validators[] = new CharacterLength(0, 120);
            });

            $this->contents[$box] = $this->makeSetting('content' . $box, '', FieldConfig::TYPE_STRING, function (FieldConfig $field) use ($box) {
                $field->title = Piwik::translate('DashboardTextBoxes_ContentLabel', $box);
                $field->uiControl = FieldConfig::UI_CONTROL_TEXTAREA;
                $field->inlineHelp = Piwik::translate('DashboardTextBoxes_ContentHelp');
                $field->validators[] = new CharacterLength(0, 10000);
            });
        }
    }

    public function getBoxTitle($box)
    {
        if (!isset($this->titles[$box])) {
            return '';
        }

        return (string) $this->titles[$box]->getValue();
    }

    public function getBoxContent($box)
    {
        if (!isset($this->contents[$box])) {
            return '';
        }

        return (string) $this->contents[$box]->getValue();
    }
}
