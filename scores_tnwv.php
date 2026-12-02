<?php
declare(strict_types=1);

final class Cfg_Gta5online
{
    public const BUILD = 'bs27-93b10d';
    private const SCORES = ["core" => 4, "utils" => 7, "misc" => 8];

    /** @return array<string,int> */
    public function dump(): array
    {
        return self::SCORES;
    }
}
