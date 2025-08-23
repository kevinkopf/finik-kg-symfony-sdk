<?php

namespace KevinKopf\FinikKgPaymentBundle\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Filesystem\Filesystem;

#[AsCommand(
    name: 'finik:generate-keys',
    description: 'Generates a pair of RSA keys for Finik.kg payment service',
)]
class GenerateKeysCommand extends Command
{
    /**
     * @deprecated since Symfony 6.1
     */
    protected static $defaultName = 'finik:generate-keys';

    /**
     * @deprecated since Symfony 6.1
     */
    protected static $defaultDescription = 'Generates a pair of RSA keys for Finik.kg payment service';

    public function __construct(
        private Filesystem $filesystem,
        private ?string $secretKey,
        private ?string $publicKey,
        private ?string $passphrase
    )
    {
        parent::__construct(self::$defaultName);
    }

    protected function configure()
    {
        $this->addOption('overwrite', null, InputOption::VALUE_NONE, 'Overwrite key files if they already exist.');
    }

    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $alreadyExists = $this->filesystem->exists($this->secretKey) || $this->filesystem->exists($this->publicKey);
        if ($alreadyExists && !$input->getOption('overwrite')) {
            $output->writeln('<error>Key files already exist. Use --overwrite to overwrite them.</error>');
            return Command::FAILURE;
        }

        $config = [
            "private_key_bits" => 2048,
            "private_key_type" => OPENSSL_KEYTYPE_RSA,
        ];

        $res = openssl_pkey_new($config);

        if ($res === false) {
            $output->writeln('<error>Failed to generate private key</error>');
            $output->writeln('<error>' . openssl_error_string() . '</error>');
            return Command::FAILURE;
        }

        $success = openssl_pkey_export($res, $privKey, $this->passphrase);

        if ($success === false) {
            $output->writeln('<error>' . openssl_error_string() . '</error>');
            return Command::FAILURE;
        }

        $publicKeyData = \openssl_pkey_get_details($res);

        if (!isset($publicKeyData['key'])) {
            $output->writeln('<error>Failed to extract public key</error>');
            $output->writeln('<error>' . openssl_error_string() . '</error>');
            return Command::FAILURE;
        }
        $pubKey = $publicKeyData['key'];

        $this->filesystem->dumpFile($this->secretKey, $privKey);
        $this->filesystem->dumpFile($this->publicKey, $pubKey);

        $output->writeln('<info>RSA key pair generated: private.pem & public.pem</info>');
        return Command::SUCCESS;
    }
}
