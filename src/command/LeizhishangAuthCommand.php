<?php

namespace app\command;

use Leizhishang\WebmanAuth\Facade\Str;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Output\OutputInterface;


class LeizhishangAuthCommand extends Command
{
    protected static $defaultName = 'leizhishang:auth';
    protected static $defaultDescription = 'leizhishang auth';

    /**
     * @return void
     */
    protected function configure()
    {
        $this->addArgument('name', InputArgument::OPTIONAL, 'Name description');
    }

    /**
     * @param InputInterface $input
     * @param OutputInterface $output
     * @return int
     */
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $name = $input->getArgument('name');
        $output->writeln('生成jwtKey开始');
        $key = Str::random(64);

        if ($name == 'show') {
            $output->writeln(config('plugin.leizhishang.auth.app.jwt.access_secret_key'));
            return self::SUCCESS;
        }

        if (file_exists($path = base_path('.env')) === false) {//不存在env文件只是查看key
            $output->writeln('生成jwtKey结束' . $key);
            return self::SUCCESS;
        }

        if (Str::contains(file_get_contents($path), 'JWT_ACCESS_KEY') === false) {//不存在这个key就加入新的
            file_put_contents($path, PHP_EOL . "JWT_ACCESS_KEY=$key" . PHP_EOL, FILE_APPEND);
        } else {
            file_put_contents($path, str_replace(
                'JWT_ACCESS_KEY=' . config('plugin.leizhishang.auth.app.jwt.access_secret_key'),
                'JWT_ACCESS_KEY=' . $key, file_get_contents($path)
            ));
        }

        if (Str::contains(file_get_contents($path), 'JWT_REFRESH_KEY') === false) {//不存在这个key就加入新的
            file_put_contents($path, PHP_EOL . "JWT_REFRESH_KEY=$key" . PHP_EOL, FILE_APPEND);
        } else {
            file_put_contents($path, str_replace(
                'JWT_REFRESH_KEY=' . config('plugin.leizhishang.auth.app.jwt.refresh_secret_key'),
                'JWT_REFRESH_KEY=' . $key, file_get_contents($path)
            ));
        }
        $output->writeln('生成jwtKey结束' . $key);
        return self::SUCCESS;
    }

}
