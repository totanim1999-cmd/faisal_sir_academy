<?php

namespace App\Exports;

use App\Models\User;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class StudentsExport implements FromCollection, WithHeadings
{
    public function __construct(protected ?string $search = null) {}

    public function collection(): Collection
    {
        return User::withCount('enrollments')
            ->when($this->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('registration_number', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get()
            ->map(fn (User $user) => [
                'registration_number' => $user->registration_number,
                'name' => $user->name,
                'phone' => $user->phone,
                'email' => $user->email,
                'enrollments_count' => $user->enrollments_count,
                'joined_at' => $user->created_at->format('d M, Y h:i A'),
            ]);
    }

    public function headings(): array
    {
        return ['রেজিস্ট্রেশন নম্বর', 'নাম', 'ফোন', 'ইমেইল', 'কোর্স সংখ্যা', 'রেজিস্ট্রেশনের তারিখ'];
    }
}
