<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 11px; }
        h1 { font-size: 16px; margin-bottom: 4px; }
        p.meta { color: #555; margin-top: 0; margin-bottom: 14px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 6px 8px; text-align: left; }
        th { background: #f3f4f6; }
    </style>
</head>
<body>
    <h1>শিক্ষার্থী তালিকা — ফয়সাল স্যার একাডেমি</h1>
    <p class="meta">মোট {{ $students->count() }} জন শিক্ষার্থী · তৈরি হয়েছে: {{ now()->format('d M, Y h:i A') }}</p>

    <table>
        <thead>
            <tr>
                <th>রেজিস্ট্রেশন নম্বর</th>
                <th>নাম</th>
                <th>ফোন</th>
                <th>ইমেইল</th>
                <th>কোর্স সংখ্যা</th>
                <th>রেজিস্ট্রেশনের তারিখ</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($students as $student)
                <tr>
                    <td>{{ $student->registration_number ?? '—' }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->phone ?? '—' }}</td>
                    <td>{{ $student->email ?? '—' }}</td>
                    <td>{{ $student->enrollments_count }}</td>
                    <td>{{ $student->created_at->format('d M, Y h:i A') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
