<?php

namespace App\Support;

class Quotes
{
    public static function all(): array
    {
        return [
            ['text' => 'Bin millik yolculuk tek bir adımla başlar.', 'author' => 'Lao Tzu'],
            ['text' => 'Hayal gücü bilgiden daha önemlidir.', 'author' => 'Albert Einstein'],
            ['text' => 'Yaratılanı severiz Yaratandan ötürü.', 'author' => 'Yunus Emre'],
            ['text' => 'Hayatta en hakiki mürşit ilimdir.', 'author' => 'Mustafa Kemal Atatürk'],
            ['text' => 'Dün dünde kaldı cancağızım, bugün yeni şeyler söylemek lazım.', 'author' => 'Mevlana'],
        ];
    }

    public static function random(): array
    {
        $all = self::all();

        return $all[array_rand($all)];
    }
}