<?php

namespace App\Exports;

use App\User;
use Carbon\Carbon; // 1. أضفنا مكتبة Carbon هنا
use Illuminate\Support\Collection; 
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class UsersExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $users;

    public function __construct(Collection $users)
    {
        $this->users = $users;
    }

    public function collection()
    {
        return $this->users;
    }

    public function styles(Worksheet $sheet)
    {
        // ملاحظة: دمجنا الخاصيتين معاً لأن تكرار المفتاح 1 كان يلغي خاصية الـ bold
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'size' => 16
                ]
            ],
        ];
    }

    public function map($row): array
    {
        // 2. حساب العمر بأمان من السنة والشهر واليوم
      $age = 'missed data'; // قيمة افتراضية لنعرف أين المشكلة

if (!empty($row->year) && !empty($row->month) && !empty($row->day)) {
    try {
        // تحويل الشهر واليوم والسنة إلى أرقام صحيحة للتأكد
        $age = Carbon::createFromDate((int)$row->year, (int)$row->month, (int)$row->day)->age;
    } catch (\Exception $e) {
        // سيطبع سبب الخطأ في الإكسل بدلاً من تركه فارغاً
        $age = 'خطأ: ' . $e->getMessage();
    }
}

        return [
            $row->id,
            $row->email,
            $row->mobile, 
            $row->nationality,
            $row->country, 
            $row->year,
            $row->month,
            $row->day,
            $age, // 3. طباعة العمر هنا
            $row->en_first_name,
            $row->en_second_name, 
            $row->en_third_name,
            $row->en_last_name,
            $row->ar_first_name,
            $row->ar_second_name,
            $row->ar_third_name,
            $row->ar_last_name, 
            $row->gender, 
            $row->martial_status,
            $row->educational_level,
            $row->educational_status,
            $row->field, 
            $row->educational_background,
            $row->ar_writing,
            $row->ar_speaking,
            $row->en_writing,
            $row->en_speaking,
            $row->city,
            $row->address,
            $row->relative_mobile_1,
            $row->relative_relation_1,
            $row->fullName_1,
            $row->relative_mobile_2,
            $row->relative_relation_2,
            $row->fullName_2,
            $row->is_committed,
            $row->is_submitted,
            $row->active,
            $row->status,
            $row->result_1, 
            $row->created_at,
            $row->updated_at,
            $row->academy_location
        ];
    }

    public function headings(): array
    {
        return [
            'id',
            'email',
            'mobile', 
            'nationality',
            'country', 
            'year',
            'month',
            'day',
            'age', // 4. إضافة عنوان العمود هنا بنفس الترتيب
            'en_first_name',
            'en_second_name', 
            'en_third_name',
            'en_last_name',
            'ar_first_name',
            'ar_second_name',
            'ar_third_name',
            'ar_last_name', 
            'gender', 
            'martial_status',
            'educational_level',
            'educational_status',
            'field', 
            'educational_background',
            'ar_writing',
            'ar_speaking',
            'en_writing',
            'en_speaking',
            'city',
            'address',
            'relative_mobile_1',
            'relative_relation_1',
            'fullName_1',
            'relative_mobile_2',
            'relative_relation_2',
            'fullName_2', 
            'is_committed',
            'is_submitted',
            'active',
            'status',
            'result_1', 
            'created_at',
            'updated_at',
            'academy_location'
        ];
    }
}