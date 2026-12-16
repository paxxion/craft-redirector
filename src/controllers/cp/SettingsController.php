<?php

namespace paxxion\craftredirector\controllers\cp;

use Craft;
use craft\web\Response;
use paxxion\craftredirector\models\Settings;
use paxxion\craftredirector\Redirector;
use paxxion\craftredirector\services\cp\AiService;

class SettingsController extends BaseCpController
{
    /**
     * @param Settings|null $settings settings with validation errors, sent back by actionSave()
     */
    public function actionIndex(?Settings $settings = null):Response
    {
        $generatedKBDate = AiService::getGeneratedKnowledgeBaseDate();
        $uploadedKBDate = AiService::getUploadedKnowledgeBaseDate();
        
        return $this->renderTemplate('pxx-redirector/cp/settings/settings', [
            'generatedKBDate' => $generatedKBDate,
            'uploadedKBDate' => $uploadedKBDate,
            'settings' => $settings ?? Redirector::getInstance()->getSettings(),
        ]);
    }

    public function actionSave():?Response
    {
        $this->requirePostRequest();

        $postData = Craft::$app->getRequest()->getBodyParams();
        
        $plugin = Redirector::getInstance();
        
        $settings = [
            'excludedNotFound' => $postData['excludedNotFound'] ?? [],
            'excludedNotFoundPatterns' => $postData['excludedNotFoundPatterns'] ?? [],
            'openAiApiKey' => $postData['openAiApiKey'] ?? '',
        ];

        if (!is_array($settings['excludedNotFound'])) {
            $settings['excludedNotFound'] = [];
        }

        if (!is_array($settings['excludedNotFoundPatterns'])) {
            $settings['excludedNotFoundPatterns'] = [];
        }

        if (!Craft::$app->getPlugins()->savePluginSettings($plugin, $settings)) {
            $this->setFailFlash(Craft::t('pxx-redirector', 'Couldn’t save settings.'));

            // send the settings with their errors back to the page
            Craft::$app->getUrlManager()->setRouteParams([
                'settings' => $plugin->getSettings(),
            ]);

            return null;
        }

        $this->setSuccessFlash(Craft::t('pxx-redirector', 'Settings saved.'));

        return $this->redirectToPostedUrl();
    }
}
