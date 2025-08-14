<?php

namespace App\Export;

use App\Models\User;
use DB;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithChunkReading;

class ReferralExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize, WithChunkReading
{
    use Exportable;

    protected $from;
    protected $to;
    protected $totalsCache = [];

    public function __construct($from, $to)
    {
        $this->from = $from;
        $this->to   = $to;
    }

    public function query()
    {
        return User::query()->select('users.id', 'users.name');
    }

    public function map($user): array
    {
        // Get totals for this user from cache prepared for current chunk
        $totals = $this->totalsCache[$user->id] ?? [
            'deposits' => 0,
            'investments' => 0,
            'withdrawals' => 0,
        ];

        return [
            $user->id,
            $user->name,
            $totals['deposits'],
            $totals['investments'],
            $totals['withdrawals'],
        ];
    }

    public function prepareRows($rows)
    {
        // Extract user IDs in this chunk
        $userIds = $rows->pluck('id')->toArray();

        // Fetch totals for this chunk in one query per table
        $deposits = DB::table('deposits')
            ->select('user_id', DB::raw('SUM(amount) as total'))
            ->whereIn('user_id', $userIds)
            ->where('status', 'approved')
            ->groupBy('user_id')
            ->pluck('total', 'user_id')
            ->toArray();

        $investments = DB::table('investments')
            ->select('user_id', DB::raw('SUM(amount) as total'))
            ->whereIn('user_id', $userIds)
            ->where('status', 'approved')
            ->groupBy('user_id')
            ->pluck('total', 'user_id')
            ->toArray();

        $withdrawals = DB::table('withdraws')
            ->select('user_id', DB::raw('SUM(amount) as total'))
            ->whereIn('user_id', $userIds)
            ->whereIn('status', ['approved', 'paid'])
            ->groupBy('user_id')
            ->pluck('total', 'user_id')
            ->toArray();

        // Build cache for fast access in map()
        foreach ($userIds as $id) {
            $this->totalsCache[$id] = [
                'deposits' => $deposits[$id] ?? 0,
                'investments' => $investments[$id] ?? 0,
                'withdrawals' => $withdrawals[$id] ?? 0,
            ];
        }

        return $rows;
    }

    public function headings(): array
    {
        return [
            'User ID',
            'Name',
            'Total Deposits',
            'Total Investments',
            'Total Withdrawals',
        ];
    }

    public function chunkSize(): int
    {
        return 1000;
    }
}
