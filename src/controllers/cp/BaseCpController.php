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

    /**
     * Builds a safe `orderBy()` array from the posted sort field and direction.
     *
     * Only the keys of `$allowedFields` are accepted (any other value falls back to
     * `$defaultField`), so posted values never reach the SQL as raw text.
     *
     * @param array $postData posted data with `sortField` and `sortDirection`
     * @param array $allowedFields posted sort field => qualified column
     * @param string $defaultField key of `$allowedFields` used when the posted field isn't allowed
     * @param string $idColumn qualified id column, used as tie-breaker
     */
    protected function getSortOrder(array $postData, array $allowedFields, string $defaultField, string $idColumn): array
    {
        $sortField = $postData['sortField'] ?? null;
        if (!is_string($sortField) || !isset($allowedFields[$sortField])) {
            $sortField = $defaultField;
        }

        $sortDirection = $postData['sortDirection'] ?? null;
        $sortDirection = is_string($sortDirection) && strtolower($sortDirection) === 'asc' ? SORT_ASC : SORT_DESC;

        return [
            $allowedFields[$sortField] => $sortDirection,
            $idColumn => $sortDirection,
        ];
    }

    /**
     * Returns a posted filter value as a trimmed string ('' when missing or not a string).
     */
    protected function getFilter(array $postData, string $name): string
    {
        $value = $postData['filters'][$name] ?? '';

        return is_string($value) || is_int($value) ? trim((string)$value) : '';
    }
}
