<?php
declare(strict_types=1);

final class PaymentRate extends Model
{
    public const TYPES = ['trip' => 'Per trip (flat)', 'weight' => 'Per ton hauled', 'distance' => 'Per kilometre'];

    public static function all(): array { return self::rows('SELECT * FROM payment_rates ORDER BY rate_type, id'); }

    /** Active rate per type (latest active wins). */
    public static function active(): array
    {
        $r = ['trip' => 0.0, 'weight' => 0.0, 'distance' => 0.0];
        foreach (self::rows('SELECT rate_type, rate FROM payment_rates WHERE active=1 ORDER BY id') as $x) $r[$x['rate_type']] = (float) $x['rate'];
        return $r;
    }

    /** Save a rate; only one rate per type may be active, so activating one deactivates the others. */
    public static function save(int $id, array $d): void
    {
        Database::transaction(function () use ($id, $d) {
            if ($d['active']) self::q('UPDATE payment_rates SET active=0 WHERE rate_type=? AND id<>?', [$d['rate_type'], $id]);
            $id ? self::update('payment_rates', $id, $d) : self::insert('payment_rates', $d);
        });
    }

    public static function delete(int $id): bool { return self::deleteById('payment_rates', $id); }
}
