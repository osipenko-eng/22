<?php

namespace Utils;

/**
 * Функция для преобразования строки в формат «Title Case»:
 * первая буква каждого слова — заглавная.
 */
function titleCase(string $text): string
{
    return ucwords(strtolower($text));
}

/**
 * Функция для обрезки строки до указанной длины
 * с добавлением «...» в конце, если строка была обрезана.
 */
function truncate(string $text, int $maxLength = 30): string
{
    if (mb_strlen($text) <= $maxLength) {
        return $text;
    }

    return mb_substr($text, 0, $maxLength - 3) . '...';
}

/**
 * Константа в пространстве имён.
 */
const APP_VERSION = '1.0.0';
