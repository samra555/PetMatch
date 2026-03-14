<?php

declare(strict_types=1);

namespace App\Pet\Presentation\Console;

use App\Pet\Application\Service\PetService;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

#[AsCommand(name: 'app:pets:import', description: 'Import pets from CSV file')]
final class ImportPetsCommand extends Command
{
    public function __construct(private readonly PetService $petService)
    {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this->addArgument('file', InputArgument::REQUIRED, 'Path to CSV file');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $file = $input->getArgument('file');
        $output->writeln("Importing pets from: $file");
        // TODO: implement CSV import logic
        return Command::SUCCESS;
    }
}

