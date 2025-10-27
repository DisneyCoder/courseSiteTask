<!doctype html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $course->title }} - Course Details</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-linear-to-br from-gray-900 via-gray-800 to-gray-900 text-gray-100 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 py-8">
        <a href="{{ route('courses.index') }}" class="inline-flex items-center mb-6 text-gray-400 hover:text-white transition-colors duration-200">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Courses
        </a>

        <!-- Course Header -->
        <div class="bg-gray-800/50 backdrop-blur-sm rounded-xl p-6 border border-gray-700/50 mb-6">
            <div class="mb-4">
                <h1 class="text-3xl font-bold text-white mb-2">{{ $course->title }}</h1>
                @if($course->category)
                    <div class="flex items-center space-x-2">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-indigo-500/10 text-indigo-400">
                            {{ $course->category }}
                        </span>
                    </div>
                @endif
            </div>
            
            <div class="prose prose-invert max-w-none">
                <p class="text-gray-300">{{ $course->description }}</p>
            </div>
        </div>

        
        @if($course->feature_video)
        <div class="bg-gray-800/50 backdrop-blur-sm rounded-xl overflow-hidden border border-gray-700/50 mb-6">
            <div class="relative pb-[56.25%]">
                <video controls class="absolute inset-0 w-full h-full object-cover">
                    <source src="{{ asset('storage/' . $course->feature_video) }}" type="video/mp4">
                    Your browser does not support the video tag.
                </video>
            </div>
        </div>
        @endif

        <div class="space-y-6">
            <div class="flex items-center justify-between">
                <h2 class="text-2xl font-bold text-white">Course Content</h2>
                <span class="text-gray-400">{{ $course->modules->count() }} {{ Str::plural('module', $course->modules->count()) }}</span>
            </div>

           
            <div class="space-y-4">
                @foreach($course->modules->sortBy('order') as $module)
                <div class="bg-gray-800/50 backdrop-blur-sm rounded-xl border border-gray-700/50 overflow-hidden">
                   
                    <div class="bg-gray-800/80 px-6 py-4 flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-indigo-500/10 text-indigo-400 font-semibold">
                                {{ $loop->iteration }}
                            </div>
                            <div>
                                <h3 class="text-lg font-medium text-white">{{ $module->title }}</h3>
                                @if($module->description)
                                <p class="text-sm text-gray-400">{{ $module->description }}</p>
                                @endif
                            </div>
                        </div>
                        <button type="button" class="toggle-module w-8 h-8 rounded-lg bg-gray-700/50 hover:bg-gray-700 transition-colors duration-200 flex items-center justify-center">
                            <svg class="w-5 h-5 text-gray-400 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                    </div>

                    <div class="module-content hidden">
                        <div class="px-6 py-4 space-y-4">
                            @forelse($module->contents->sortBy('order') as $content)
                            <div class="bg-gray-900/50 rounded-lg p-4">
                                <div class="flex items-start">
                                    <div class="shrink-0 w-8 h-8 rounded-full bg-indigo-500/10 flex items-center justify-center mr-3">
                                        <span class="text-indigo-400 text-sm">{{ $loop->iteration }}</span>
                                    </div>
                                    <div class="flex-1">
                                        <h4 class="text-white font-medium mb-2">{{ $content->title }}</h4>
                                        @switch($content->type)
                                            @case('text')
                                                <div class="prose prose-invert max-w-none">
                                                    <p class="text-gray-300">{{ $content->text }}</p>
                                                </div>
                                                @break
                                            @case('image')
                                                <div class="mt-2">
                                                    <img src="{{ asset('storage/' . $content->file) }}" alt="{{ $content->title }}" class="rounded-lg max-h-96 object-cover">
                                                </div>
                                                @break
                                            @case('video')
                                                <div class="mt-2 aspect-w-16 aspect-h-9">
                                                    <video controls class="rounded-lg">
                                                        <source src="{{ asset('storage/' . $content->file) }}" type="video/mp4">
                                                        Your browser does not support the video tag.
                                                    </video>
                                                </div>
                                                @break
                                            @case('link')
                                                <a href="{{ $content->link }}" target="_blank" rel="noopener noreferrer" 
                                                    class="inline-flex items-center text-indigo-400 hover:text-indigo-300 transition-colors duration-200">
                                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path>
                                                    </svg>
                                                    Visit Resource
                                                </a>
                                                @break
                                        @endswitch
                                    </div>
                                </div>
                            </div>
                            @empty
                            <div class="text-center py-4 text-gray-400">
                                No content available in this module
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.toggle-module').forEach(button => {
                button.addEventListener('click', function() {
                    const moduleContent = this.closest('.bg-gray-800/50').querySelector('.module-content');
                    const icon = this.querySelector('svg');
                    
                    if (moduleContent.classList.contains('hidden')) {
                        moduleContent.classList.remove('hidden');
                        moduleContent.style.maxHeight = moduleContent.scrollHeight + 'px';
                        icon.style.transform = 'rotate(180deg)';
                    } else {
                        moduleContent.style.maxHeight = '0';
                        icon.style.transform = 'rotate(0deg)';
                        setTimeout(() => {
                            moduleContent.classList.add('hidden');
                        }, 200);
                    }
                });
            });
        });
    </script>

    <style>
        .module-content {
            transition: max-height 0.2s ease-out;
            max-height: 0;
            overflow: hidden;
        }
        .module-content:not(.hidden) {
            max-height: none;
        }
    </style>
</body>
</html>