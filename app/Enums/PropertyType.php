<?php

namespace App\Enums;

/**
 * The house type of a property. The subdivision only builds row house, duplex
 * and quadruplex units.
 *
 * @method static PropertyType ROWHOUSE()
 * @method static PropertyType DUPLEX()
 * @method static PropertyType QUADRUPLEX()
 */
class PropertyType extends Enum
{
    const ROWHOUSE   = 'rowhouse';
    const DUPLEX     = 'duplex';
    const QUADRUPLEX = 'quadruplex';

    /**
     * Map of value to human-readable label, in the order the office lists them.
     *
     * @return array<string, string>
     */
    public static function labels(): array
    {
        return [
            self::ROWHOUSE   => 'Rowhouse',
            self::DUPLEX     => 'Duplex',
            self::QUADRUPLEX => 'Quadruplex',
        ];
    }

    /**
     * Map of value to short abbreviation.
     *
     * @return array<string, string>
     */
    public static function shortLabels(): array
    {
        return [
            self::ROWHOUSE   => 'RH',
            self::DUPLEX     => 'D',
            self::QUADRUPLEX => 'QP',
        ];
    }

    /**
     * Human-readable label for this instance.
     */
    public function label(): string
    {
        return self::labels()[$this->value] ?? $this->value;
    }

    /**
     * Short abbreviation for this instance.
     */
    public function shortLabel(): string
    {
        return self::shortLabels()[$this->value] ?? $this->value;
    }
}
