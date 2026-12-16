<?php

namespace paxxion\craftredirector\controllers\cp;

use Craft;
use craft\web\Response;
use paxxion\craftredirector\services\cp\AiService;

class AiController extends BaseCpController
{
    public function actionVerifyConnection():Response
    {
        // POST only: these actions write files and/or call OpenAI (with a cost), so they need CSRF protection
        $this->requirePostRequest();

        return $this->asJson(AiService::verifyConnection());
    }

    public function actionGetSuggestions():Response
    {
        $this->requirePostRequest();
        $postData = Craft::$app->getRequest()->getBodyParams();

        return $this->asJson(AiService::getSuggestions($postData));
    }

    public function actionGenerateKnowledgeBase():Response
    {
        // POST only: these actions write files and/or call OpenAI (with a cost), so they need CSRF protection
        $this->requirePostRequest();

        return $this->asJson(AiService::generateKnowledgeBase());
    }

    public function actionUploadKnowledgeBase():Response
    {
        // POST only: these actions write files and/or call OpenAI (with a cost), so they need CSRF protection
        $this->requirePostRequest();

        return $this->asJson(AiService::uploadKnowledgeBase());
    }
}
