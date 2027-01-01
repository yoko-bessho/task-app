@extends('layouts.app')
@section('title', 'タスクを編集')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-lg shadow p-6">
    <h1 class="text-2xl font-bold mb-6">タスクを編集</h1>

    <form method="POST" action="{{ route('tasks.update', $task) }}" class="space-y-5">
        @csrf
        @method('PUT')
        <x-task-form
            :task="$task"
            :categories="$categories"
            :tags="$tags"/>
        <div class="flex justify-end gap-3">
            <a href="{{ route('tasks.show', $task) }}" class="rounded-md border border-gray-300 px-4 py-2 text-gray-700 hover:bg-gray-50">キャンセル</a>
            <button type="submit" class="rounded-md bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700">更新する</button>
        </div>
    </form>
</div>
@endsection