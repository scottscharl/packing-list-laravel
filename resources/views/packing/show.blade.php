@extends('layouts.app')

@section('content')
    <div class="mx-auto flex flex-col space-y-4 rounded p-3 bg-white">
        <div>
            <nav class="flex flex-row space-x-2 font-mono text-sm">
                @foreach($labels as $name => $label)
                    <x-day-link
                        :dayName="$name"
                        :isActive="strtolower($name) === $day"
                        :label="$label"
                    />
                @endforeach
            </nav>
            <div class="mt-4 pl-2 flex items-center">
                <h1 class="text-2xl">School Packing List</h1>
                <a href="/">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4 ml-3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                    </svg>
                </a>
            </div>
        </div>

        <div class="p-2 rounded border border-transparent bg-white space-y-4">
            <section class="space-y-2">
                <h2 class="text-xl">Lion</h2>
                <ul class="space-y-2">
                    @foreach($data['lion'] as $item)
                        <li class="py-2 px-4 border border-rose-700 bg-rose-200 text-black rounded">{{ $item }}</li>
                    @endforeach
                </ul>
            </section>
            <section class="space-y-2">
                <h2 class="text-xl">Star</h2>
                <ul class="space-y-2">
                    @foreach($data['star'] as $item)
                        <li class="py-2 px-4 border border-purple-700 bg-purple-200 text-black rounded">{{ $item }}</li>
                    @endforeach
                </ul>
            </section>
        </div>

        <footer></footer>
    </div>
@endsection
