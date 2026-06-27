@extends('layouts.app')

@section('title', 'My To-Do List')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-6">My To-Do List</h1>

    {{-- Add new todo form --}}
    <form action="{{ route('todos.store') }}" method="POST" class="mb-8">
        @csrf
        <div class="flex gap-3">
            <input
                type="text"
                name="title"
                placeholder="What needs to be done?"
                required
                maxlength="255"
                autofocus
                class="flex-1 border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent"
                value="{{ old('title') }}"
            >
            <button
                type="submit"
                class="bg-blue-500 hover:bg-blue-600 active:bg-blue-700 text-white font-semibold px-5 py-2.5 rounded-lg text-sm transition-colors"
            >
                Add Item
            </button>
        </div>
        @error('title')
            <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
        @enderror
    </form>

    {{-- Summary bar --}}
    @if($todos->isNotEmpty())
        <div class="flex items-center justify-between mb-4 text-sm text-gray-500">
            <span>{{ $todos->count() }} {{ Str::plural('item', $todos->count()) }} total</span>
            <span class="font-medium text-green-600">
                {{ $todos->where('completed', true)->count() }} completed
            </span>
        </div>
    @endif

    {{-- Todo list --}}
    @if($todos->isEmpty())
        <div class="text-center py-12 text-gray-400">
            <svg class="w-12 h-12 mx-auto mb-3 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
            <p class="text-sm">No to-do items yet. Add one above!</p>
        </div>
    @else
        <ul class="divide-y divide-gray-100">
            @foreach($todos as $todo)
            <li class="flex items-center gap-4 py-3 group">

                {{-- Toggle button --}}
                <form action="{{ route('todos.toggle', $todo) }}" method="POST" class="flex-shrink-0">
                    @csrf
                    @method('PATCH')
                    <button
                        type="submit"
                        title="{{ $todo->completed ? 'Mark as pending' : 'Mark as completed' }}"
                        class="w-5 h-5 rounded border-2 flex items-center justify-center transition-all
                            {{ $todo->completed
                                ? 'bg-green-500 border-green-500 text-white'
                                : 'border-gray-300 hover:border-green-400 bg-white' }}"
                    >
                        @if($todo->completed)
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
                            </svg>
                        @endif
                    </button>
                </form>

                {{-- Title --}}
                <span class="flex-1 text-sm {{ $todo->completed ? 'line-through text-gray-400' : 'text-gray-800' }}">
                    {{ $todo->title }}
                </span>

                {{-- Status badge --}}
                @if($todo->completed)
                    <span class="text-xs font-medium text-green-600 bg-green-50 border border-green-200 px-2 py-0.5 rounded-full">
                        Done
                    </span>
                @else
                    <span class="text-xs font-medium text-yellow-600 bg-yellow-50 border border-yellow-200 px-2 py-0.5 rounded-full">
                        Pending
                    </span>
                @endif

            </li>
            @endforeach
        </ul>
    @endif
</div>
@endsection
