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
use Maatwebsite\Excel\Concerns\WithCustomChunkSize;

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
        return User::select(
            'users.id',
            'users.name',
            DB::raw('COALESCE(SUM(d.amount), 0) AS total_deposits'),
            DB::raw('COALESCE(SUM(i.amount), 0) AS total_investments'),
            DB::raw('COALESCE(SUM(w.amount), 0) AS total_withdrawals')
        )
        ->leftJoin('deposits as d', function ($join) {
            $join->on('users.id', '=', 'd.user_id')
                 ->where('d.status', '=', 'approved');
        })
        ->leftJoin('investments as i', function ($join) {
            $join->on('users.id', '=', 'i.user_id')
                 ->where('i.status', '=', 'approved');
        })
        ->leftJoin('withdraws as w', function ($join) {
            $join->on('users.id', '=', 'w.user_id')
                 ->whereIn('w.status', ['approved', 'paid']);
        })
        ->groupBy('users.id', 'users.name')
        ->orderBy('users.id');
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

    public function chunkSize(): int
    {
        return 1000; // processes 1000 users at a time
    }
}
