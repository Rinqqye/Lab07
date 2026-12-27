# Лабораторная работа № 7. Робот в лабиринте

**ФИО** — Емельянов Павел Алексеевич  
**Группа** — ИТД-21 
**Вариант 5** · [Карта](variants/variant-5.txt) · [Условия на GitHub](https://github.com/vasilevIT/computer-science/tree/main/lab7/variants)

## Запуск

В терминале из папки lab7 с PHP 8.x CLI выполните

```sh
php -v
php -l robot.php
php robot.php
php maze.php
php compare.php
php test.php
php tests.php
```

Сторонние библиотеки не нужны. Команда `php robot.php` выводит маршруты робота. `php maze.php` запускает пять примеров преподавателя. `php compare.php` сравнивает решения на картах из [common.php](common.php). Тесты выводят OK для каждой успешной проверки и останавливаются при ошибке.

- [Контроллер робота](robot.php) и [BFS преподавателя](maze.php)
- [Автоматические тесты](tests.php) и [отчёт с протоколом запусков](report.md)
- [Исходник для редактора Mermaid](flowchart.mmd) и [векторное изображение](flowchart.svg)

![Блок-схема движения робота](flowchart.svg)

Файлы maze.php, test.php и variants/variant-5.txt взяты без изменений из [репозитория преподавателя](https://github.com/vasilevIT/computer-science/tree/9153d5d4d0583a3b5d74ddb82170742700ef9aa4/lab7). В robot.php реализованы функции заготовки starter.php. В tests.php результаты контроллера сверяются с rightHand из образца.
