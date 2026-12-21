@php
    $isEdit = $exam->exists;
    $questions = $isEdit
        ? $exam->questions->map(fn ($q) => ['id' => $q->id, 'question' => $q->question, 'options' => $q->options, 'correct_option' => $q->correct_option])->all()
        : [];
@endphp

<x-admin-layout :title="$title">
    <form
        method="POST"
        action="{{ $isEdit ? route('admin.exams.update', $exam) : route('admin.exams.store') }}"
        class="space-y-6"
        x-data="{
            questions: {{ Js::from($questions ?: [['question' => '', 'options' => ['', '', '', ''], 'correct_option' => 0]]) }},
        }"
    >
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-6 sm:p-8">
            <h2 class="font-semibold text-slate-900">পরীক্ষার তথ্য</h2>
            <div class="mt-5 grid sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">কোর্স</label>
                    <select name="course_id" required class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                        <option value="">— নির্বাচন করুন —</option>
                        @foreach ($courses as $c)
                            <option value="{{ $c->id }}" {{ old('course_id', $exam->course_id) == $c->id ? 'selected' : '' }}>{{ $c->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">শিরোনাম (যেমন: ক্লাস ৩ - পরীক্ষা)</label>
                    <input type="text" name="title" value="{{ old('title', $exam->title) }}" required class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">বিবরণ (ঐচ্ছিক)</label>
                    <textarea name="description" rows="2" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">{{ old('description', $exam->description) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">সময়সীমা (মিনিট, ঐচ্ছিক)</label>
                    <input type="number" name="duration_minutes" value="{{ old('duration_minutes', $exam->duration_minutes) }}" min="1" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
                <div class="flex items-center gap-2 pt-6">
                    <input type="checkbox" name="is_published" id="is_published" value="1" {{ old('is_published', $exam->is_published ?? false) ? 'checked' : '' }} class="rounded border-slate-300 text-violet-600 focus:ring-violet-400">
                    <label for="is_published" class="text-sm text-slate-700">শিক্ষার্থীদের জন্য চালু থাকবে</label>
                </div>
            </div>
        </div>

        <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-6 sm:p-8">
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-slate-900">প্রশ্নসমূহ (MCQ)</h2>
                <button type="button" @click="questions.push({ question: '', options: ['', '', '', ''], correct_option: 0 })" class="text-sm font-medium text-violet-700 hover:text-violet-800 cursor-pointer">+ প্রশ্ন যোগ করুন</button>
            </div>

            <div class="mt-5 space-y-5">
                <template x-for="(q, qIndex) in questions" :key="qIndex">
                    <div class="rounded-xl bg-slate-50 p-4">
                        <input type="hidden" :name="'questions[' + qIndex + '][id]'" :value="q.id">
                        <div class="flex items-start gap-2">
                            <span class="mt-2.5 text-sm font-semibold text-slate-500 shrink-0" x-text="(qIndex + 1) + '.'"></span>
                            <textarea :name="'questions[' + qIndex + '][question]'" x-model="q.question" rows="2" placeholder="প্রশ্ন লিখুন" class="flex-1 rounded-lg ring-1 ring-slate-200 px-3.5 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-violet-400"></textarea>
                            <button type="button" @click="questions.splice(qIndex, 1)" class="mt-1 h-8 w-8 shrink-0 rounded-lg text-red-500 hover:bg-red-100 flex items-center justify-center cursor-pointer">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>

                        <div class="mt-3 pl-6 space-y-2">
                            <template x-for="(opt, oIndex) in q.options" :key="oIndex">
                                <div class="flex items-center gap-2.5">
                                    <input type="radio" :name="'questions[' + qIndex + '][correct_option]'" :value="oIndex" x-model.number="q.correct_option" class="text-emerald-600 focus:ring-emerald-400 shrink-0">
                                    <input type="text" :name="'questions[' + qIndex + '][options][' + oIndex + ']'" x-model="q.options[oIndex]" :placeholder="'অপশন ' + (oIndex + 1)" class="flex-1 rounded-lg ring-1 ring-slate-200 px-3 py-1.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-violet-400">
                                    <button type="button" x-show="q.options.length > 2" @click="q.options.splice(oIndex, 1); if (q.correct_option >= q.options.length) q.correct_option = 0" class="h-7 w-7 shrink-0 rounded-lg text-red-400 hover:bg-red-100 flex items-center justify-center cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </div>
                            </template>
                            <button type="button" @click="q.options.push('')" class="text-xs font-medium text-violet-700 hover:text-violet-800 cursor-pointer">+ অপশন যোগ করুন</button>
                            <p class="text-xs text-slate-400">সঠিক উত্তরের পাশের রেডিও বাটনে ক্লিক করুন</p>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="px-7 py-3 rounded-xl text-sm font-semibold text-white bg-gradient-brand shadow-lg shadow-violet-200 hover:opacity-95 transition cursor-pointer">
                {{ $isEdit ? 'আপডেট করুন' : 'পরীক্ষা তৈরি করুন' }}
            </button>
            <a href="{{ route('admin.exams.index') }}" class="px-7 py-3 rounded-xl text-sm font-semibold text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50 transition">বাতিল</a>
        </div>
    </form>
</x-admin-layout>
