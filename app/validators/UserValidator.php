<?php
namespace App\Validators;

/** Valida formato e tamanho dos campos básicos de uma conta. */
class UserValidator
{
    /**
     * Valida os campos básicos e retorna erros indexados pelo nome do campo.
     * @return array<string,string> Mensagens de erro indexadas pelo campo.
     */
    public function validate(array $input): array
    {
        $errors = [];

        $name = $input['name'] ?? '';
        if (!is_string($name) || trim($name) === '') {
            $errors['name'] = 'Informe o nome.';
        } elseif (mb_strlen($name) > 100) {
            $errors['name'] = 'O nome deve ter no máximo 100 caracteres.';
        }

        $lastName = $input['last_name'] ?? '';
        if (!is_string($lastName) || trim($lastName) === '') {
            $errors['last_name'] = 'Informe o sobrenome.';
        } elseif (mb_strlen($lastName) > 100) {
            $errors['last_name'] = 'O sobrenome deve ter no máximo 100 caracteres.';
        }

        $email = $input['email'] ?? '';
        if (
            !is_string($email) || mb_strlen($email) > 150
            || !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            $errors['email'] = 'Informe um e-mail válido.';
        }

        $description = $input['description'] ?? '';
        if (!is_string($description)) {
            $errors['description'] = 'Informe uma descrição válida.';
        } elseif (mb_strlen($description, 'UTF-8') > 500) {
            $errors['description'] = 'A descrição deve ter no máximo 500 caracteres.';
        }

        return $errors;
    }
}