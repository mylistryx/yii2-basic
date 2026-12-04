<?php

namespace app\components\controllers;

use yii\base\Model;
use yii\console\Controller as BaseController;
use yii\helpers\BaseConsole;
use yii\helpers\Console;

class ConsoleController extends BaseController
{
    public $color = true;

    protected function dumpModel(Model $model): void
    {
        $this->blue('Model: ');
        $this->cyan($model::class);
        $this->eol();
        $this->strip();
        $this->dumpArray($model->toArray());
    }

    protected function dumpArray(array $array): void
    {
        foreach ($array as $key => $value) {
            $this->red($key . ': ');
            $this->yellow($value);
            $this->eol();
        }
    }

    public function error(string $message): void
    {
        $this->stderr($message, BaseConsole::FG_RED);
    }

    public function red(string $message): void
    {
        $this->stdout($message, BaseConsole::FG_RED);
    }

    public function green(string $message): void
    {
        $this->stdout($message, BaseConsole::FG_GREEN);
    }

    public function blue(string $message): void
    {
        $this->stdout($message, BaseConsole::FG_BLUE);
    }

    public function yellow(string $message): void
    {
        $this->stdout($message, BaseConsole::FG_YELLOW);
    }

    public function light(string $message): void
    {
        $this->stdout($message, BaseConsole::FG_GREY);
    }

    public function cyan(string $message): void
    {
        $this->stdout($message, BaseConsole::FG_CYAN);
    }

    public function purple(string $message): void
    {
        $this->stdout($message . PHP_EOL, BaseConsole::FG_PURPLE);
    }

    public function white(string $message): void
    {
        $this->stdout($message, BaseConsole::FG_BLACK, BaseConsole::BOLD);
    }

    public function eol(): void
    {
        $this->stdout(PHP_EOL);
    }

    public function strip(): void
    {
        $this->white('--------------------------------------------');
        $this->eol();
    }

    public function clear(): void
    {
        Console::clearScreen();
    }
}
