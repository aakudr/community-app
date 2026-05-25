<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Calendar - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-serif">
    <div class="min-h-screen bg-white">
        <header class="border-b border-black p-4">
            <div class="max-w-6xl mx-auto flex justify-between items-center">
                <h1 class="text-2xl font-bold">Calendar</h1>
                <a href="{{ route('calendar.events.create') }}" class="btn">+ New Event</a>
            </div>
        </header>
        
        <main class="max-w-6xl mx-auto p-4">
            <div class="border border-black">
                <div class="grid grid-cols-7 border-b border-black">
                    @foreach(['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'] as $day)
                        <div class="p-4 text-center font-bold border-r border-black last:border-r-0">{{ $day }}</div>
                    @endforeach
                </div>
                
                @php
                    $startOfMonth = now()->startOfMonth();
                    $endOfMonth = now()->endOfMonth();
                    $startOfCalendar = $startOfMonth->copy()->startOfWeek();
                    $endOfCalendar = $endOfMonth->copy()->endOfWeek();
                    $current = $startOfCalendar->copy();
                @endphp
                
                <div class="grid grid-cols-7">
                    @while($current <= $endOfCalendar)
                        @php
                            $isCurrentMonth = $current->month === now()->month;
                            $dayEvents = $events->filter(fn($e) => $e->starts_at->isSameDay($current));
                        @endphp
                        <div class="min-h-[120px] p-2 border-r border-b border-black last:border-r-0 {{ !$isCurrentMonth ? 'bg-gray-50' : '' }}">
                            <div class="font-bold mb-1">{{ $current->day }}</div>
                            @foreach($dayEvents as $event)
                                <a href="{{ route('calendar.events.show', $event) }}" class="block text-sm border border-black p-1 mb-1 hover:bg-black hover:text-white transition-colors">
                                    {{ $event->title }}
                                </a>
                            @endforeach
                        </div>
                        @php $current->addDay(); @endphp
                    @endwhile
                </div>
            </div>
        </main>
    </div>
</body>
</html>
