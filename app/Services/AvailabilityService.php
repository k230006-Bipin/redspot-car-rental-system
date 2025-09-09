<?php
namespace App\Services;

use App\Models\Schedule;
use Illuminate\Support\Facades\DB;

class AvailabilityService {
    /**
     * return true if vehicle is available for given range
     */
    public function isAvailable(int $vehicleId, string $from, string $to): bool {
        return DB::transaction(function() use ($vehicleId, $from, $to) {
            // lock relevant rows to prevent race conditions
            $overlap = Schedule::where('vehicle_id', $vehicleId)
                ->where(function($q) use ($from, $to) {
                    $q->whereBetween('from_at', [$from, $to])
                      ->orWhereBetween('to_at', [$from, $to])
                      ->orWhereRaw('? BETWEEN from_at AND to_at', [$from])
                      ->orWhereRaw('? BETWEEN from_at AND to_at', [$to]);
                })
                ->lockForUpdate()
                ->exists();

            return !$overlap;
        });
    }
}
