<?php
declare(strict_types=1);
require_once __DIR__ . '/robot.php';
require_once __DIR__ . '/maze.php';

// Сравнение на одной и той же исходной карте.
foreach (labMaps() as $name => $lines) {
    try {
        $robot = solveRobot(parseRobotMap($lines));
        $search = bfs(parseMaze($lines));
        echo json_encode(['case' => $name, 'robot' => $robot, 'bfs' => $search],
            JSON_THROW_ON_ERROR), PHP_EOL;
    } catch (InvalidArgumentException $e) {
        echo "$name input_error ", $e->getMessage(), PHP_EOL;
    }
}
