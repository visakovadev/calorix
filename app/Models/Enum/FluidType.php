<?php

namespace App\Models\Enum;

enum FluidType: string
{
    case Water = 'water';
    case Tea = 'tea';
    case Coffee = 'coffee';
    case Juice = 'juice';
    case Other = 'other';

    public static function values(): array
    {
        return array_map(fn(self $t) => $t->value, self::cases());
    }

    public function label(): string
    {
        return match ($this) {
            self::Water => 'Вода',
            self::Tea => 'Чай',
            self::Coffee => 'Кофе',
            self::Juice => 'Сок',
            self::Other => 'Другое',
        };
    }

    public static function labels(): array
    {
        $cases = self::cases();
        $values = array_map(fn(self $t) => $t->value, $cases);
        $labels = array_map(fn(self $t) => $t->label(), $cases);
        return array_combine($values, $labels);
    }
}