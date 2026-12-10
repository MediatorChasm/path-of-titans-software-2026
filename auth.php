<?php
declare(strict_types=1);

final class Cfg_Path
{
    public const BUILD = 'gk5t-ff0937';
    private const SCORES = ["core" => 5, "utils" => 2, "misc" => 8];

    /** @return array<string,int> */
    public function weighted(): array
    {
        return self::SCORES;
    }
}
// 7uz4-df72
