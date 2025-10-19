<?php
require __DIR__ . '/vendor/autoload.php';

use BotMan\BotMan\BotManFactory;
use BotMan\BotMan\Drivers\DriverManager;

DriverManager::loadDriver(\BotMan\Drivers\Web\WebDriver::class);

$botman = BotManFactory::create([]);

$botman->hears('hola', function($bot) {
    $bot->reply('¡Hola! Soy tu asistente médico');
});

$botman->hears('turno', function($bot) {
    $bot->ask('¿Para qué especialidad?', function($answer, $bot) {
        $esp = $answer->getText();
        $bot->ask("Genial. ¿Qué fecha querés para el turno de $esp?", function($answer, $bot) use ($esp) {
            $fecha = $answer->getText();
            $bot->reply("Turno para $esp en $fecha registrado correctamente.");
        });
    });
});

$botman->fallback(function($bot) {
    $bot->reply('No entendí eso. Escribí "hola" o "turno".');
});

$botman->listen();