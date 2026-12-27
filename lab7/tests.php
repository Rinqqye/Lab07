<?php
declare(strict_types=1);
require_once __DIR__ . '/robot.php';
require_once __DIR__ . '/maze.php';

set_error_handler(function ($level, $message) {
    throw new ErrorException($message, 0, $level);
});

function check(bool $ok, string $test): void
{
    if (!$ok) {
        throw new RuntimeException("Ошибка теста $test");
    }
}

// Ожидаемые статус и число перемещений для робота, затем для BFS.
$expected = [
    'A' => ['found', 4, 'found', 4],
    'B' => ['found', 8, 'found', 8],
    'C' => ['trapped', 0, 'no_path', null],
    // На 16-м шаге в S направление западное. Повтор на 17-м, в (2,1).
    'D' => ['cycle', 17, 'found', 4],
    'E' => ['found', 2, 'found', 2],
    'V5' => ['cycle', 26, 'no_path', null],
    'Fork' => ['found', 5, 'found', 3],
];
check(turnRobot(0, -1) === 3 && turnRobot(3, 1) === 0, 'Повороты');
foreach (labMaps() as $name => $rows) {
    if (!isset($expected[$name])) {
        try {
            parseRobotMap($rows);
            throw new RuntimeException("Пропущена ошибка $name");
        } catch (InvalidArgumentException $e) {
            echo "$name OK\n";
            continue;
        }
    }
    $maze = parseMaze($rows);
    foreach (['solveRobot' => 0, 'bfs' => 2] as $solve => $i) {
        $test = "$name $solve";
        $result = $solve($i === 0 ? parseRobotMap($rows) : $maze);
        if ($i === 0) {
            check($result === rightHand($maze), "$test сравнение с эталоном");
        }
        $path = $result['path'];
        check($result['status'] === $expected[$name][$i], $test);
        check(($path ? count($path) - 1 : null) === $expected[$name][$i+1], $test);
        if ($path) {
            check($path[0] === $maze['start'], $test);
            check((end($path) === $maze['goal']) === ($result['status'] === 'found'), $test);
        }
        foreach ($path as $j => [$r, $c]) {
            check(canMove($maze['grid'], [$r, $c]), $test);
            if ($j > 0) {
                [$pr, $pc] = $path[$j-1];
                check(abs($r-$pr) + abs($c-$pc) === 1, $test);
            }
        }
        echo "$test OK\n";
    }
}
