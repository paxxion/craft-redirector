<?php

namespace paxxion\craftredirector\controllers\cp;

use craft\web\Controller;
use paxxion\craftredirector\Redirector;

/**
 * Base class for every control panel controller of the plugin.
 *
 * The plugin's CP URLs start with `redirector/...` instead of the plugin handle,
 * so Craft doesn't run its own `accessPlugin-<handle>` check on them: every action
 * must check the plugin permission itself.
 */
abstract class BaseCpController extends Controller
{
    protected array|bool|int $allowAnonymous = self::ALLOW_ANONYMOUS_NEVER;

    public function beforeAction($action): bool
    {
        if (!parent::beforeAction($action)) {
            return false;
        }

        $this->requirePermission(Redirector::PERMISSION_ACCESS);

        return true;
    }
}
