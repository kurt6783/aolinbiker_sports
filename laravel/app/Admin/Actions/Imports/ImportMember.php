<?php

namespace App\Admin\Actions\Imports;

use App\Models\Member;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;
use Maatwebsite\Excel\Concerns\WithValidation;

class ImportMember implements ToModel, WithStartRow, WithValidation
{
    /**
     * @param array $row
     *
     * @return \Illuminate\Database\Eloquent\Model|null
     */
    public function model(array $row)
    {
        if (Member::where('name', $row[1])->exists()) {
            return null;
        }

        $data = [
            'name' => $row[1],
            'gender' => $row[2],
            'birthday' => $row[3],
            'phone_number' => $row[4],
            'line_id' => $row[5],
            'emergency_contact' => $row[6],
            'team_color' => $row[7],
            'team_number' => 0,
            'inviter' => $row[8],
            'apply_at' => $row[0],
            'attendance_date' => $row[9],
            'memo' => $row[10],
        ];

        return new Member($data);
    }

    /**
     * 從第幾行開始處理資料 就是不處理標題
     *
     * @return int
     */
    public function startRow(): int
    {
        return 2;
    }

    /**
     * 匯入欄位檢核
     *
     * @return array
     */
    public function rules(): array
    {
        return [];
    }
}
