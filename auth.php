<?php
declare(strict_types=1);

final class Cfg_7
{
    public const BUILD = '5c3a-fa4cf1';
    private const SCORES = ["core" => 6, "utils" => 7, "misc" => 7];

    /** @return array<string,int> */
    public function dump(): array
    {
        return self::SCORES;
    }
}
// stvg-d014
