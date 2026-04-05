<?php

declare(strict_types=1);

namespace App\Auth\Application\UseCase\Register;

use App\Auth\Application\Service\OtpServiceInterface;
use App\Auth\Domain\Service\PasswordHasherInterface;
use App\Shared\Application\Bus\EventBusInterface;
use App\Shared\Domain\Exception\ValidationException;
use App\Shared\Domain\ValueObject\Email;
use App\Shared\Domain\ValueObject\Uuid;
use App\User\Domain\Entity\User;
use App\User\Domain\Event\UserRegisteredEvent;
use App\User\Domain\Repository\UserRepositoryInterface;

final class RegisterUseCase
{
    public function __construct(
        private readonly UserRepositoryInterface $userRepository,
        private readonly PasswordHasherInterface $passwordHasher,
        private readonly OtpServiceInterface $otpService,
        private readonly EventBusInterface $eventBus,
    ) {}

    public function __invoke(RegisterRequest $request): RegisterResponse
    {
        $email = Email::fromString($request->email);

        if ($this->userRepository->findByEmail($email) !== null) {
            throw new ValidationException(['email' => 'Почта уже используется']);
        }

        // Верифицируем OTP — пользователь подтвердил почту
        $this->otpService->verify((string) $email, $request->code, 'register');

        $user = User::create(
            id:           Uuid::generate(),
            email:        $email,
            passwordHash: $this->passwordHasher->hash($request->password),
            name:         $request->name,
        );

        $this->userRepository->save($user);
        $this->eventBus->publish(new UserRegisteredEvent($user->getId()));

        return new RegisterResponse(
            userId: (string) $user->getId(),
            email:  (string) $user->getEmail(),
        );
    }
}

