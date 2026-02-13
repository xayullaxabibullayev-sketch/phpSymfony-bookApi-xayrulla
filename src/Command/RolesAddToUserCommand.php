<?php

namespace App\Command;

use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Style\SymfonyStyle;

#[AsCommand(
    name: 'roles:add-to-user',
    description: "Foydalanuvchiga yangi rol qo'shish",
    aliases: ['r:add']
)]
class RolesAddToUserCommand extends Command
{
    public function __construct(
        private readonly UserRepository $userRepository,
        private readonly EntityManagerInterface $entityManager // Bazaga saqlash uchun
    ) {
        parent::__construct();
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $io = new SymfonyStyle($input, $output);

        // 1. ID ni so'rash va tekshirish
        $userId = $io->ask('Foydalanuvchi ID sini kiriting');

        if (!$userId) {
            $io->error("ID kiritish majburiy!");
            return Command::FAILURE;
        }

        // 2. Foydalanuvchini bazadan qidirish
        $user = $this->userRepository->find($userId);

        if (!$user) {
            $io->error("ID: {$userId} bo'lgan foydalanuvchi topilmadi!");
            return Command::FAILURE;
        }

        // 3. Rolni so'rash
        $newRole = $io->ask('Qaysi rolni qo\'shmoqchisiz? (masalan: ROLE_ADMIN)');

        if (!$newRole) {
            $io->error("Rol nomi bo'sh bo'lishi mumkin emas!");
            return Command::FAILURE;
        }

        // 4. Rolni qo'shish (massivga dublikat qo'shilmasligini ta'minlash)
        $currentRoles = $user->getRoles();
        if (!in_array(strtoupper($newRole), $currentRoles)) {
            $currentRoles[] = strtoupper($newRole);
            $user->setRoles($currentRoles);

            // 5. Bazaga saqlash
            $this->entityManager->flush();
            $io->success("Foydalanuvchiga (ID: {$userId}) '{$newRole}' roli muvaffaqiyatli qo'shildi!");
        } else {
            $io->note("Foydalanuvchida bu rol allaqachon mavjud.");
        }

        return Command::SUCCESS;
    }
}
