<?php

namespace App\Services;

use App\Models\Item;
use App\Models\Rental;
use Carbon\CarbonImmutable;

class RentalAvailability
{
    /**
     * @return array<string, int>
     */
    public function availabilityByDay(Item $item, CarbonImmutable $startDate, CarbonImmutable $endDate): array
    {
        $reservedByDay = [];

        for ($date = $startDate; $date->lte($endDate); $date = $date->addDay()) {
            $reservedByDay[$date->toDateString()] = 0;
        }

        $reservations = $item->rentals()
            ->whereIn('rentals.status', Rental::RESERVING_STATUSES)
            ->whereDate('rentals.start_date', '<=', $endDate->toDateString())
            ->whereDate('rentals.end_date', '>=', $startDate->toDateString())
            ->get();

        foreach ($reservations as $reservation) {
            $reservationStart = CarbonImmutable::instance($reservation->start_date);
            $reservationEnd = CarbonImmutable::instance($reservation->end_date);
            $firstDay = $reservationStart->greaterThan($startDate) ? $reservationStart : $startDate;
            $lastDay = $reservationEnd->lessThan($endDate) ? $reservationEnd : $endDate;

            for ($date = $firstDay; $date->lte($lastDay); $date = $date->addDay()) {
                $reservedByDay[$date->toDateString()] += (int) $reservation->pivot->qty;
            }
        }

        return array_map(
            fn (int $reserved): int => max(0, (int) $item->stock - $reserved),
            $reservedByDay,
        );
    }
}
