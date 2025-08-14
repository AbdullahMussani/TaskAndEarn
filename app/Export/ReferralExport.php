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

    public function __construct($from, $to)
    {
        $this->from = $from;
        $this->to   = $to;
    }

    public function query()
    {
        return User::query()
            ->select(
                'users.id',
                'users.name',
                DB::raw('COALESCE(d.total_deposits, 0) as total_deposits'),
                DB::raw('COALESCE(i.total_investments, 0) as total_investments'),
                DB::raw('COALESCE(w.total_withdrawals, 0) as total_withdrawals')
            )
            ->leftJoin(
                DB::raw('(
                    SELECT user_id, SUM(amount) AS total_deposits
                    FROM deposits
                    WHERE status = "approved"
                    GROUP BY user_id
                ) AS d'),
                'users.id',
                '=',
                'd.user_id'
            )
            ->leftJoin(
                DB::raw('(
                    SELECT user_id, SUM(amount) AS total_investments
                    FROM investments
                    WHERE status = "approved"
                    GROUP BY user_id
                ) AS i'),
                'users.id',
                '=',
                'i.user_id'
            )
            ->leftJoin(
                DB::raw('(
                    SELECT user_id, SUM(amount) AS total_withdrawals
                    FROM withdraws
                    WHERE status IN ("approved", "paid")
                    GROUP BY user_id
                ) AS w'),
                'users.id',
                '=',
                'w.user_id'
            )
            ->orderBy('users.id');
    }

    public function map($user): array
    {
        return [
            $user->id,
            $user->name,
            $user->total_deposits,
            $user->total_investments,
            $user->total_withdrawals,
        ];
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
        return 1000; // Only load 1000 users at a time
    }
}
