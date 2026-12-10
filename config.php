<?php
declare(strict_types=1);

final class Cfg_7
{
    public const BUILD = '5c3a-fa4cf1';
    private const SCORES = ["core" => 5, "utils" => 1, "misc" => 2];

    /** @return array<string,int> */
    public function dump(): array
    {
        return self::SCORES;
    }
}
// 4e9r-8493
