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
            DB::raw('(SELECT COALESCE(SUM(amount), 0) 
                      FROM deposits 
                      WHERE user_id = users.id 
                        AND status = "approved") as total_deposits'),
            DB::raw('(SELECT COALESCE(SUM(amount), 0) 
                      FROM investments 
                      WHERE user_id = users.id 
                        AND status = "approved") as total_investments'),
            DB::raw('(SELECT COALESCE(SUM(amount), 0) 
                      FROM withdraws
                      WHERE user_id = users.id 
                        AND status IN ("approved", "paid")) as total_withdrawals')
        )->orderBy('users.id');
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
