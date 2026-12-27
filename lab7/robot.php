<?php
declare(strict_types=1);
require_once __DIR__ . '/common.php';

function turnRobot(int $direction, int $quarterTurns): int
{
    return (($direction + $quarterTurns) % 4 + 4) % 4;
}

function canStep(array $map, int $row, int $col): bool
{
    return $row >= 0 && $row < count($map)
        && $col >= 0 && $col < strlen($map[$row])
        && $map[$row][$col] !== '#';
}

function atGoal(array $position, array $goal): bool
{
    return $position === $goal;
}

function solveRobot(array $maze): array
{
    [$r, $c] = $maze['start'];
    $dir = 1; // Восток
    $path = [[$r, $c]];
    $seen = [];
    $checks = 0;

    while (true) {
        if (atGoal([$r, $c], $maze['goal'])) {
            $status = 'found';
            break;
        }
        $state = "$r,$c,$dir";
        if (isset($seen[$state])) {
            $status = 'cycle';
            break;
        }
        $seen[$state] = true;

        // Направо, прямо, налево, назад.
        foreach ([1, 0, -1, 2] as $turn) {
            $next = turnRobot($dir, $turn);
            [$dr, $dc] = ROBOT_DIRS[$next];
            $checks++;
            if (canStep($maze['rows'], $r + $dr, $c + $dc)) {
                $r += $dr;
                $c += $dc;
                $dir = $next;
                $path[] = [$r, $c];
                continue 2; // К проверке цели после шага
            }
        }
        $status = 'trapped';
        break;
    }
    $moves = count($path) - 1;
    $processed = count($seen);
    return compact('status', 'path', 'moves', 'processed', 'checks');
}

if (realpath($_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    runMaps('solveRobot');
}
