<?php

declare(strict_types=1);

namespace Hexa\App\Http\Requests\User;

use Hexa\App\DTOs\User\CreateUserDTO;
use Hexa\App\Http\Requests\FormRequest;

/**
 * Validates and types the create-user HTTP request.
 * Converts to DTO via toDTO() for passing to the handler/service.
 */
final class CreateUserRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name'                  => 'required|min:2|max:100',
            'email'                 => 'required|email',
            'password'              => 'required|min:8|confirmed',
            'password_confirmation' => 'required',
        ];
    }

    public function toDTO(): CreateUserDTO
    {
        return new CreateUserDTO(
            name:     $this->name,
            email:    $this->email,
            password: $this->password,
        );
    }
}
