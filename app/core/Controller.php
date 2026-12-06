<?php
declare(strict_types=1);

/**
 * Base controller. Each page has one controller whose handle() method reads the request,
 * validates input, calls models and either redirects (after a successful POST) or renders a view.
 */
abstract class Controller
{
    protected ?array $user;

    public function __construct()
    {
        $this->user = Auth::user();
    }

    abstract public function handle(string $page): void;

    protected function render(string $view, array $data = []): void
    {
        view($view, $data);
    }

    /** Show validation errors on the same request (so the form keeps the submitted values). */
    protected function failValidation(array $errors): void
    {
        http_response_code(422);
        flash_errors($errors);
    }

    protected function isCompany(): bool { return ($this->user['role'] ?? '') === 'company'; }

    protected function companyId(): int { return (int) ($this->user['company_id'] ?? 0); }
}
