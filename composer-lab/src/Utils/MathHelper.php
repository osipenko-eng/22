<?php

namespace Utils;

class MathHelper
{
    public static function factorial(int $n): int
    {
        if ($n <= 1) {
            return 1;
        }

        return $n * self::factorial($n - 1);
    }

    public static function isPrime(int $n): bool
    {
        if ($n < 2) {
            return false;
        }

        for ($i = 2; $i * $i <= $n; $i++) {
            if ($n % $i === 0) {
                return false;
            }
        }

        return true;
    }

    public static function fibonacci(int $count): array
    {
        $result = [];

        if ($count <= 0) {
            return $result;
        }

        $a = 0;
        $b = 1;

        for ($i = 0; $i < $count; $i++) {
            $result[] = $a;
            $temp = $a + $b;
            $a = $b;
            $b = $temp;
        }

        return $result;
    }
}
