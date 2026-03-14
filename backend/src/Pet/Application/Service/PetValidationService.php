<?php

declare(strict_types=1);

namespace App\Pet\Application\Service;

use App\Pet\Application\UseCase\CreatePet\CreatePetRequest;
use App\Shared\Domain\Exception\ValidationException;

final class PetValidationService
{
    private const ALLOWED_SPECIES = ['dog', 'cat', 'bird', 'rabbit', 'other'];
    private const ALLOWED_GENDERS = ['male', 'female'];

    public function validate(CreatePetRequest $request): void
    {
        $errors = [];
        if (empty($request->name)) {
            $errors['name'] = 'Name is required';
        }
        if (!in_array($request->species, self::ALLOWED_SPECIES, true)) {
            $errors['species'] = 'Invalid species';
        }
        if (!in_array($request->gender, self::ALLOWED_GENDERS, true)) {
            $errors['gender'] = 'Invalid gender';
        }
        if ($request->ageMonths < 0) {
            $errors['age_months'] = 'Age must be non-negative';
        }
        if (!empty($errors)) {
            throw new ValidationException($errors);
        }
    }
}

