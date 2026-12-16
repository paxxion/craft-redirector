<?php

namespace paxxion\craftredirector\models;

use Craft;
use craft\base\Model;
use craft\helpers\App;
use paxxion\craftredirector\helpers\RegexHelper;

/**
 * Redirector settings
 */
class Settings extends Model
{
    public $excludedNotFound = [];
    public $excludedNotFoundPatterns = [];

    public $openAiApiKey = '';

    protected function defineRules(): array
    {
        $rules = parent::defineRules();
        $rules[] = [['excludedNotFoundPatterns'], 'validatePatterns'];

        return $rules;
    }

    /**
     * Every excluded 404 pattern must be a valid regular expression
     * (empty rows are ignored).
     */
    public function validatePatterns(string $attribute): void
    {
        $invalid = [];
        foreach ((array)$this->$attribute as $row) {
            $pattern = trim((string)($row['pattern'] ?? ''));
            if ($pattern !== '' && !RegexHelper::isValid($pattern)) {
                $invalid[] = $pattern;
            }
        }

        if ($invalid) {
            $this->addError($attribute, Craft::t('pxx-redirector', 'Invalid regular expression: {patterns}', [
                'patterns' => implode(', ', $invalid),
            ]));
        }
    }

    public function getOpenAiApiKey()
    {
        $expanded = App::parseEnv($this->openAiApiKey);
        $resolved = Craft::getAlias($expanded);

        return $resolved;
    }
}
