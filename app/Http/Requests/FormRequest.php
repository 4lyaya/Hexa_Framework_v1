<?php

declare(strict_types=1);

namespace Hexa\App\Http\Requests;

use Hexa\Core\Request;
use Hexa\Core\Validator;
use Hexa\App\Exceptions\Http\ValidationException;

/**
 * FormRequest — base class for typed request validation objects.
 *
 * Subclasses define validation rules in rules() and can override
 * authorize() to gate access before validation runs.
 *
 * Usage:
 *   class CreateUserRequest extends FormRequest
 *   {
 *       public function rules(): array {
 *           return ['name' => 'required|min:2', 'email' => 'required|email'];
 *       }
 *   }
 *
 *   // In controller:
 *   $req = CreateUserRequest::fromRequest($request);
 *   $dto = new CreateUserDTO($req->name, $req->email, $req->password);
 */
abstract class FormRequest
{
    private array $validated = [];

    protected function __construct(private readonly Request $request) {}

    /** @return array<string, string> Rule map: ['field' => 'required|min:3'] */
    abstract public function rules(): array;

    /**
     * Authorization gate — override to add permission checks.
     * Return false to abort with 403.
     */
    public function authorize(): bool { return true; }

    /**
     * Validate and return a hydrated instance.
     *
     * @throws \RuntimeException if authorize() returns false
     * @throws ValidationException if validation fails
     */
    public static function fromRequest(Request $request): static
    {
        $instance = new static($request);

        if (!$instance->authorize()) {
            throw new \RuntimeException('Unauthorized.', 403);
        }

        $validator = new Validator();

        if (!$validator->validate($request->all(), $instance->rules())) {
            throw new ValidationException($validator->getErrors());
        }

        $instance->validated = $request->all();
        return $instance;
    }

    /** Access validated input by property name. */
    public function __get(string $name): mixed
    {
        return $this->validated[$name] ?? null;
    }

    public function validated(): array { return $this->validated; }
    public function input(string $key, mixed $default = null): mixed
    {
        return $this->validated[$key] ?? $default;
    }
}
