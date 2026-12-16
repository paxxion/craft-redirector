<?php

namespace paxxion\craftredirector\controllers\cp;

use Craft;
use craft\web\Response;
use paxxion\craftredirector\services\cp\AiService;

class AiController extends BaseCpController
{
    public function actionVerifyConnection():Response
    {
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
        return $this->asJson(AiService::generateKnowledgeBase());
    }

    public function actionUploadKnowledgeBase():Response
    {
        return $this->asJson(AiService::uploadKnowledgeBase());
    }
}
