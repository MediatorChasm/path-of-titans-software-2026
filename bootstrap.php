<?php
declare(strict_types=1);

final class Cfg_Path
{
    public const BUILD = 'gk5t-ff0937';
    private const SCORES = ["core" => 5, "utils" => 8, "misc" => 2];

    /** @return array<string,int> */
    public function dump(): array
    {
        return self::SCORES;
    }
}
// w42z-f33c
