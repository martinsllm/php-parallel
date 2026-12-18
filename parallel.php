<?php

use parallel\Runtime;

$runtime = new Runtime();

$runtime->run(function () {
    echo 'Executando tarefa demorada 2' . PHP_EOL;
    sleep(2);
    echo 'Finalizando tarefa demorada 2' . PHP_EOL;
});

echo 'Executando tarefa demorada 1' . PHP_EOL;
sleep(3);
echo 'Finalizando tarefa demorada 1' . PHP_EOL;