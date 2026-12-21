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
    <h1>{{ $exam->title }} — ফলাফল</h1>
    <p class="meta">{{ $exam->course->title ?? '' }} · মোট সাবমিশন {{ $submissions->count() }}টি · তৈরি হয়েছে: {{ now()->format('d M, Y h:i A') }}</p>

    <table>
        <thead>
            <tr>
                <th>র‍্যাংক</th>
                <th>নাম</th>
                <th>ইমেইল</th>
                <th>ফোন</th>
                <th>প্রাপ্ত নম্বর</th>
                <th>মোট নম্বর</th>
                <th>শতাংশ</th>
                <th>সাবমিট করেছেন</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($submissions as $index => $submission)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $submission->user->name ?? '—' }}</td>
                    <td>{{ $submission->user->email ?? '' }}</td>
                    <td>{{ $submission->user->phone ?? '' }}</td>
                    <td>{{ $submission->score }}</td>
                    <td>{{ $submission->total }}</td>
                    <td>{{ $submission->total ? round($submission->score / $submission->total * 100) : 0 }}%</td>
                    <td>{{ $submission->submitted_at->format('d M, Y h:i A') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
