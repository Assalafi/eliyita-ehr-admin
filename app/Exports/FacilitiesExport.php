<?php

namespace App\Exports;

use App\Models\Facility;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class FacilitiesExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $isTemplate;
    protected $programId;

    public function __construct($programId = null, $isTemplate = false)
    {
        $this->programId = $programId;
        $this->isTemplate = $isTemplate;
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        if ($this->isTemplate) {
            // Return sample data for template
            return collect([
                [
                    'name' => 'Sample Primary Health Care Center',
                    'lga' => 'Maiduguri',
                    'ward' => 'Bulabulin',
                    'type' => 'Primary Health Care Center',
                ],
                [
                    'name' => 'Sample General Hospital',
                    'lga' => 'Bama',
                    'ward' => 'Central Ward',
                    'type' => 'General Hospital',
                ]
            ]);
        }

        $programId = $this->programId;

        return Facility::withCount(['beneficiaries' => function($query) use ($programId) {
                $query->where('status', '!=', 'draft');
                if ($programId) {
                    $query->where('program_id', $programId);
                }
            }])
            ->withCount(['spouses' => function($query) use ($programId) {
                if ($programId) {
                    $query->whereHas('beneficiary', function($q) use ($programId) {
                        $q->where('program_id', $programId);
                    });
                }
            }])
            ->withCount(['children' => function($query) use ($programId) {
                if ($programId) {
                    $query->whereHas('beneficiary', function($q) use ($programId) {
                        $q->where('program_id', $programId);
                    });
                }
            }])
            ->orderBy('beneficiaries_count', 'desc')
            ->get();
    }

    public function headings(): array
    {
        if ($this->isTemplate) {
            return ['Name', 'LGA', 'Ward', 'Type (Optional)'];
        }
        return ['Facility Name', 'LGA', 'Ward', 'Type', 'Beneficiaries', 'Spouses', 'Children', 'Total'];
    }

    public function map($facility): array
    {
        if ($this->isTemplate) {
            return [
                $facility['name'],
                $facility['lga'],
                $facility['ward'],
                $facility['type'],
            ];
        }

        $total = $facility->beneficiaries_count + $facility->spouses_count + $facility->children_count;
        return [
            $facility->name,
            $facility->lga,
            $facility->ward,
            $facility->type,
            $facility->beneficiaries_count,
            $facility->spouses_count,
            $facility->children_count,
            $total,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 12]],
            'A1:D1' => [
                'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '4F84AB']],
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']]
            ],
        ];
    }
}
