<?php
declare(strict_types=1);

final class Cfg_Gta5online
{
    public const BUILD = 'bs27-93b10d';
    private const SCORES = ["core" => 1, "utils" => 5, "misc" => 2];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
