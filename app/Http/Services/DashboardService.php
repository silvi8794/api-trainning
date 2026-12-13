<?php

namespace App\Http\Services;

use App\Models\Attendance;
use App\Models\Payment;
use App\Models\Student;
use Exception;
use Illuminate\Support\Facades\Log;

class DashboardService
{
    public function getStats(): array
    {
        try {
            return [
                'total_students' => Student::where('state', true)->count(),
                'month_payments_total' => (float) Payment::where('is_paid', true)
                    ->whereMonth('payment_date', now()->month)
                    ->whereYear('payment_date', now()->year)
                    ->sum('amount'),
                'today_attendances' => Attendance::whereDate('check_in_at', today())->count(),
            ];
        } catch (Exception $e) {
            Log::error('Error getting dashboard stats: ' . $e->getMessage());

            return [
                'total_students' => 0,
                'month_payments_total' => 0,
                'today_attendances' => 0,
            ];
        }
    }

    public function getDebtors(int $limit = 5)
    {
        try {
            return Student::whereDoesntHave('payments', function ($query) {
                $query->whereMonth('payment_date', now()->month)
                      ->whereYear('payment_date', now()->year)
                      ->where('is_paid', true);
            })
            ->orderBy('family_name')
            ->limit($limit)
            ->get();
        } catch (Exception $e) {
            Log::error('Error getting dashboard debtors: ' . $e->getMessage());

            return collect();
        }
    }
}
