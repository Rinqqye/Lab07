<?php
declare(strict_types=1);

// По часовой стрелке, начиная с севера.
const ROBOT_DIRS = [[-1, 0], [0, 1], [1, 0], [0, -1]];

function parseRobotMap(array $rows): array
{
    $rows = array_values($rows);
    if (!$rows || !is_string($rows[0]) || $rows[0] === '') {
        throw new InvalidArgumentException('Пустая карта');
    }
    $width = strlen($rows[0]);
    $points = ['S' => [], 'G' => []];
    foreach ($rows as $r => $row) {
        if (!is_string($row) || strlen($row) !== $width) {
            throw new InvalidArgumentException('Разная длина строк');
        }
        for ($c = 0; $c < $width; $c++) {
            $ch = $row[$c];
            if (!str_contains('#.SG', $ch)) {
                throw new InvalidArgumentException("Неизвестный символ ($r,$c)");
            }
            if (isset($points[$ch])) {
                $points[$ch][] = [$r, $c];
            }
        }
    }
    foreach ($points as $ch => $cells) {
        if (count($cells) !== 1) {
            throw new InvalidArgumentException("Требуется ровно одна клетка $ch");
        }
    }
    return ['rows' => $rows, 'start' => $points['S'][0], 'goal' => $points['G'][0]];
}

function labMaps(): array
{
    $variant = file(__DIR__ . '/variants/variant-5.txt', FILE_IGNORE_NEW_LINES);
    if ($variant === false) {
        throw new RuntimeException('Не удалось прочитать карту варианта 5');
    }
    return [
        'A' => ['#######', '#S...G#', '#######'],
        'B' => ['#######', '#S#..G#', '#.#.#.#', '#...#.#', '#######'],
        'C' => ['#####', '#S#G#', '#####'],
        'D' => ['#######', '#S....#', '#.....#', '#..G..#', '#.....#', '#.....#', '#######'],
        'E' => ['S.G'],
        'V5' => $variant,
        'Fork' => ['######', '#S..G#', '#.####', '######'],
        'F1' => [],
        'F2' => ['S.', '..G'],
        'F3' => ['S..'],
        'F4' => ['SSG'],
        'F5' => ['S?G'],
    ];
}

function runMaps(callable $solve): void
{
    foreach (labMaps() as $name => $rows) {
        try {
            $maze = parseRobotMap($rows);
        } catch (InvalidArgumentException $e) {
            echo "$name input_error ", $e->getMessage(), PHP_EOL;
            continue;
        }
        $result = $solve($maze);
        $path = $result['path'];
        $length = $result['status'] === 'found' ? count($path) - 1 : '-';
        $coords = array_map(fn($p) => "($p[0],$p[1])", $path);
        printf("%s %s length=%s moves=%s checks=%d path=%s\n", $name, $result['status'],
            $length, $result['moves'] ?? '-', $result['checks'], implode(' ', $coords) ?: '-');
    }
}
