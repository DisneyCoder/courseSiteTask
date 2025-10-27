<!doctype html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Course</title>
    <link rel="dns-prefetch" href="//cdn.jsdelivr.net">
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>
    <meta name="description" content="Create an engaging course and share your knowledge">
    <style>
        .module {
            @apply transition-all duration-300 ease-in-out;
        }
        .module:hover {
            @apply shadow-lg shadow-indigo-500/10;
        }
    </style>
</head>
<body class="bg-gray-900 text-gray-100 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 py-8">
        <div class="max-w-2xl mx-auto mb-8 text-center">
            <h1 class="text-4xl font-bold text-white mb-3">Create New Course</h1>
            <div class="h-1 w-20 bg-indigo-500 mx-auto mb-4"></div>
            <p class="text-gray-400 text-lg">Share your knowledge by creating an engaging course</p>
        </div>

        <div class="space-y-6">
            <div class="w-full space-y-6">
                @if (session('success'))
                    <div class="flex p-4 rounded-lg bg-green-500/10 border border-green-500/20">
                        <svg class="w-5 h-5 text-green-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="text-green-400">{{ session('success') }}</p>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="flex p-4 rounded-lg bg-red-500/10 border border-red-500/20">
                        <svg class="w-5 h-5 text-red-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <p class="text-red-400 font-medium">There were errors with your submission:</p>
                            <ul class="mt-2 list-disc list-inside text-sm text-red-400">
                                @foreach ($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('courses.store') }}" enctype="multipart/form-data" id="course-form">
                    @csrf

                    <div class="bg-gray-800 rounded-xl p-6 border border-gray-700">
                        <div class="flex items-center space-x-3 mb-6">
                            <div class="h-8 w-1 bg-indigo-500 rounded-full"></div>
                            <h2 class="text-xl font-semibold text-white">Course Details</h2>
                        </div>

                        <div class="grid grid-cols-1 gap-6">
                            <div class="relative">
                                <label for="title" class="block text-sm font-medium text-gray-400 mb-1">Course Title *</label>
                                <input type="text" id="title" name="title" required 
                                    value="{{ old('title') }}"
                                    class="w-full bg-gray-900 border-gray-700 text-white rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200"
                                    placeholder="Enter course title">
                            </div>

                            <div class="relative">
                                <label for="description" class="block text-sm font-medium text-gray-400 mb-1">Course Description</label>
                                <textarea id="description" name="description" rows="4"
                                    class="w-full bg-gray-900 border-gray-700 text-white rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200"
                                    placeholder="Enter course description">{{ old('description') }}</textarea>
                            </div>

                            <div class="space-y-3">
                                <label class="block text-sm font-medium text-gray-300">Feature Video</label>
                                <div class="relative group">
                                    <input type="file" id="feature-video-input" name="feature_video" accept="video/*" 
                                        class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                                    <div class="p-4 border-2 border-dashed border-gray-700 rounded-lg bg-gray-900 group-hover:border-indigo-500 transition-colors duration-200">
                                        <div class="flex flex-col items-center justify-center">
                                            <p class="text-base font-medium text-gray-400 group-hover:text-indigo-400 mb-2">Upload Video</p>
                                            <p class="text-sm text-gray-400 group-hover:text-indigo-400">Drag and drop your video here, or click to browse</p>
                                            <p class="text-xs text-gray-500 mt-1">MP4, WebM</p>
                                        </div>
                                    </div>
                                </div>
                                <div id="feature-preview" class="hidden">
                                    <div class="relative rounded-lg overflow-hidden">
                                        <video controls class="w-full"></video>
                                        <button type="button" onclick="removeVideo()" class="absolute top-2 right-2 p-1 bg-gray-900/80 rounded-full hover:bg-red-500 transition-colors duration-200">
                                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-800 rounded-xl p-6 border border-gray-700 mt-6">
                        <div class="flex items-center space-x-3 mb-6">
                            <div class="h-8 w-1 bg-purple-500 rounded-full"></div>
                            <h2 class="text-xl font-semibold text-white">Additional Information</h2>
                        </div>

                        <div class="relative">
                            
                             <label for="title" class="mb-4 block text-sm font-medium text-gray-400 mb-1">Course Category</label>
                            <input type="text" id="category" name="category" placeholder="" 
                            
                                class="form-input peer w-full bg-gray-900/50 border-gray-700 text-white rounded-lg px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200">
                        </div>
                    </div>

                    <div class="bg-gray-800 rounded-xl p-6 border border-gray-700 mt-6">
                        <div class="flex items-center justify-between mb-6">
                            <div class="flex items-center space-x-3">
                                <div class="h-8 w-1 bg-green-500 rounded-full"></div>
                                <div>
                                    <h2 class="text-xl font-semibold text-white">Course Modules</h2>
                                    <p class="text-sm text-gray-400" id="modules-count">No modules added yet</p>
                                </div>
                            </div>
                            <button type="button" id="add-module" 
                                class="px-4 py-2 bg-indigo-600 text-white rounded-xl hover:bg-indigo-700 transition-colors duration-200">
                                Add Module
                            </button>
                        </div>

                        <div id="client-errors" class="mt-3"></div>

                        <div id="modules" class="space-y-4"></div>

                        <div id="empty-modules" class="py-8">
                            <div class="text-center py-8 border-2 border-dashed border-gray-700 rounded-lg">
                                <h3 class="text-lg font-medium text-gray-300 mb-2">No modules yet</h3>
                                <p class="text-gray-400">Get started by creating a new module</p>
                            </div>
                        </div>
                    </div>

                    <div class="sticky bottom-0 left-0 right-0 mt-6 py-4 bg-gray-900 border-t border-gray-800">
                        <div class="max-w-6xl mx-auto px-4 flex items-center justify-between">
                            <button type="button" onclick="window.history.back()"
                                class="px-4 py-2 bg-gray-800 text-gray-300 rounded-xl hover:bg-gray-700 transition-colors duration-200">
                                Cancel
                            </button>
                            <button type="submit" 
                                class="px-6 py-3 bg-linear-to-r from-green-500 to-emerald-500 text-white font-medium rounded-xl hover:opacity-90 transition-opacity duration-200">
                                Create Course
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Templates --}}
    <template id="module-template">
        <div class="module bg-gray-800/50 backdrop-blur-sm border border-gray-700/50 rounded-xl overflow-hidden transition-all duration-300 ease-in-out" data-module-index="__MID__">
            <div class="bg-gray-800/80 px-6 py-4 flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-indigo-500/10 text-indigo-400 font-semibold">
                        __MID_DISPLAY__
                    </div>
                    <div>
                        <h3 class="text-lg font-medium text-white flex items-center gap-2">
                            <span>Module __MID_DISPLAY__</span>
                            <button type="button" class="toggle-module w-6 h-6 rounded-full bg-gray-700/50 hover:bg-gray-700 transition-colors duration-200 flex items-center justify-center">
                                <svg class="w-4 h-4 text-gray-400 transform transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>
                        </h3>
                        <p class="text-sm text-gray-400 mt-0.5">Add learning materials and resources</p>
                    </div>
                </div>
                <div class="flex items-center space-x-3">
                    <button type="button" class="add-content px-3 py-2 bg-indigo-500/10 text-indigo-400 rounded-lg hover:bg-indigo-500/20 transition-colors duration-200">
                        Add Content
                    </button>
                    <button type="button" class="remove-module px-3 py-2 text-gray-400 hover:text-red-400 rounded-lg hover:bg-red-500/10 transition-colors duration-200">
                        Remove
                    </button>
                </div>
            </div>

            <div class="module-body px-6 py-5 space-y-6">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1.5">Module Title *</label>
                        <input type="text" name="modules[__MID__][title]" required
                            class="w-full bg-gray-900/50 border border-gray-700 text-white rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200"
                            placeholder="Enter module title" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-400 mb-1.5">Module Description</label>
                        <input type="text" name="modules[__MID__][description]"
                            class="w-full bg-gray-900/50 border border-gray-700 text-white rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200"
                            placeholder="Enter module description" />
                    </div>
                </div>

                <input type="hidden" name="modules[__MID__][order]" value="__MID__">

                <div class="contents space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="h-6 w-1 bg-purple-500 rounded-full"></div>
                            <h4 class="text-lg font-medium text-white">Module Contents</h4>
                        </div>
                        <span class="text-sm text-gray-400 content-counter">No contents added</span>
                    </div>
                    <div class="contents-list space-y-4"></div>
                </div>
            </div>
        </div>
    </template>

    <template id="content-template">
        <div class="content bg-gray-900/50 backdrop-blur-sm border border-gray-800 rounded-lg overflow-hidden" data-content-index="__CID__">
            <div class="bg-gray-800/50 px-4 py-3 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 rounded-full bg-indigo-500/10 flex items-center justify-center">
                        <span class="text-indigo-400 text-sm content-number"></span>
                    </div>
                    <span class="text-gray-300 font-medium">Content Item</span>
                </div>
                <button type="button" class="remove-content p-1.5 text-gray-400 hover:text-red-400 rounded-lg hover:bg-red-500/10 transition-all duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                </button>
            </div>

            <div class="p-4 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="relative">
                        <label class="block text-sm text-gray-400 mb-1">Content Type</label>
                        <div class="relative">
                            <select name="modules[__MID__][contents][__CID__][type]" 
                                class="content-type w-full bg-gray-800/50 border-gray-700 text-white rounded-lg px-4 py-2.5 appearance-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200">
                                <option value="text">Text Content</option>
                                <option value="image">Image Upload</option>
                                <option value="video">Video Content</option>
                                <option value="link">External Link</option>
                            </select>
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                    <div class="relative">
                        <label class="block text-sm text-gray-400 mb-1">Content Title</label>
                        <input type="text" name="modules[__MID__][contents][__CID__][title]"
                            class="w-full bg-gray-800/50 border-gray-700 text-white rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200" 
                            placeholder="Enter a title for this content" />
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="field-text">
                        <label class="block text-sm text-gray-400 mb-1">Content Text</label>
                        <textarea name="modules[__MID__][contents][__CID__][text]" rows="3"
                            class="w-full bg-gray-800/50 border-gray-700 text-white rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200"
                            placeholder="Enter your content text here..."></textarea>
                    </div>

                    <div class="field-file hidden">
                        <div class="relative group">
                            <input type="file" name="modules[__MID__][contents][__CID__][file]" 
                                class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" />
                            <div class="p-6 border-2 border-dashed border-gray-700 rounded-lg bg-gray-800/50 group-hover:border-indigo-500 transition-all duration-200">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="p-3 bg-indigo-500/10 rounded-full mb-3">
                                        <svg class="w-8 h-8 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                        </svg>
                                    </div>
                                    <p class="text-base text-gray-300 group-hover:text-indigo-400 transition-colors duration-200">Drop your file here, or click to browse</p>
                                    <p class="text-sm text-gray-500 mt-1">Maximum file size: 50MB</p>
                                </div>
                            </div>
                        </div>
                        <div class="file-preview mt-3 hidden">
                            <div class="flex items-center space-x-3 p-3 bg-gray-800/30 rounded-lg">
                                <div class="p-2 bg-indigo-500/10 rounded-lg">
                                    <svg class="w-6 h-6 text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm text-gray-300 truncate file-name">filename.ext</p>
                                    <p class="text-xs text-gray-500 file-size">0 KB</p>
                                </div>
                                <button type="button" class="remove-file p-1 text-gray-400 hover:text-red-400 transition-colors duration-200">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="field-link hidden">
                        <label class="block text-sm text-gray-400 mb-1">External Link</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path>
                                </svg>
                            </div>
                            <input type="text" name="modules[__MID__][contents][__CID__][link]"
                                class="w-full bg-gray-800/50 border-gray-700 text-white rounded-lg pl-10 pr-4 py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200"
                                placeholder="https://example.com" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </template>

    <script>
        (function() {
            let moduleIndex = 0;
            const moduleContainer = document.getElementById('modules');
            const addModuleBtn = document.getElementById('add-module');
            const featureVideoInput = document.getElementById('feature-video-input');
            const featurePreview = document.getElementById('feature-preview');
            const courseForm = document.getElementById('course-form');

            const formatFileSize = (bytes) => {
                if (bytes === 0) return '0 B';
                const k = 1024;
                const sizes = ['B', 'KB', 'MB', 'GB'];
                const i = Math.floor(Math.log(bytes) / Math.log(k));
                return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
            };

            const animateElement = (element, animation) => {
                element.style.opacity = '0';
                element.style.transform = 'translateY(20px)';
                
                requestAnimationFrame(() => {
                    element.style.transition = 'all 0.3s ease-out';
                    element.style.opacity = '1';
                    element.style.transform = 'translateY(0)';
                });
            };

            const handleVideoPreview = (file) => {
                if (!file) return;
                
                if (!featurePreview.querySelector('video')) {
                    featurePreview.innerHTML = `
                        <div class="relative rounded-lg overflow-hidden">
                            <video controls class="w-full"></video>
                            <button type="button" onclick="removeVideo()" 
                                class="absolute top-2 right-2 p-1 bg-gray-900/80 rounded-full hover:bg-red-500 transition-colors duration-200">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                </svg>
                            </button>
                        </div>
                    `;
                }
                
                const video = featurePreview.querySelector('video');
                video.src = URL.createObjectURL(file);
                featurePreview.classList.remove('hidden');
            };

            window.removeVideo = () => {
                featureVideoInput.value = '';
                featurePreview.classList.add('hidden');
                setTimeout(() => {
                    featurePreview.innerHTML = '';
                }, 300);
            };

            const updateModuleCount = () => {
                const count = document.querySelectorAll('.module').length;
                const countText = count === 0 ? 'No modules added yet' : 
                    count === 1 ? '1 module added' : `${count} modules added`;
                document.getElementById('modules-count').textContent = countText;
                document.getElementById('empty-modules').style.display = count === 0 ? 'block' : 'none';
            };

            const updateContentNames = (moduleEl, mIndex) => {
                const contents = Array.from(moduleEl.querySelectorAll('.content'));
                contents.forEach((cEl, idx) => {
                    cEl.setAttribute('data-content-index', idx);
                    cEl.querySelectorAll('input,textarea,select').forEach(inp => {
                        if (inp.name) {
                            inp.name = inp.name.replace(/modules\[\d+\]\[contents\]\[\d+\]/, `modules[${mIndex}][contents][${idx}]`);
                        }
                    });
                });
            };

            const handleContentFields = (contentEl) => {
                const typeSelect = contentEl.querySelector('.content-type');
                const fields = {
                    text: contentEl.querySelector('.field-text'),
                    file: contentEl.querySelector('.field-file'),
                    link: contentEl.querySelector('.field-link')
                };

                const updateFields = () => {
                    Object.values(fields).forEach(field => field.classList.add('hidden'));
                    const type = typeSelect.value;
                    if (type === 'text') fields.text.classList.remove('hidden');
                    if (['image', 'video'].includes(type)) fields.file.classList.remove('hidden');
                    if (type === 'link') fields.link.classList.remove('hidden');
                };

                const fileInput = contentEl.querySelector('input[type="file"]');
                const filePreview = contentEl.querySelector('.file-preview');
                const fileName = contentEl.querySelector('.file-name');
                const fileSize = contentEl.querySelector('.file-size');

                fileInput?.addEventListener('change', (e) => {
                    const file = e.target.files[0];
                    if (file) {
                        fileName.textContent = file.name;
                        fileSize.textContent = formatFileSize(file.size);
                        filePreview.classList.remove('hidden');
                    }
                });

                contentEl.querySelector('.remove-file')?.addEventListener('click', () => {
                    fileInput.value = '';
                    filePreview.classList.add('hidden');
                });

                typeSelect.addEventListener('change', updateFields);
                updateFields();
            };

            const addContent = (moduleEl, mIndex) => {
                const contentsList = moduleEl.querySelector('.contents-list');
                const cIndex = contentsList.children.length;
                const template = document.getElementById('content-template').innerHTML;
                const html = template.replace(/__MID__/g, mIndex).replace(/__CID__/g, cIndex);
                
                const wrapper = document.createElement('div');
                wrapper.innerHTML = html;
                const contentEl = wrapper.firstElementChild;

                contentEl.querySelector('.content-number').textContent = (cIndex + 1).toString().padStart(2, '0');

                handleContentFields(contentEl);

                contentEl.querySelector('.remove-content').addEventListener('click', () => {
                    contentEl.classList.add('scale-95', 'opacity-0');
                    setTimeout(() => {
                        contentEl.remove();
                        updateContentNames(moduleEl, mIndex);
                    }, 200);
                });

                contentsList.appendChild(contentEl);
                animateElement(contentEl);
            };

            const renderModule = () => {
                const template = document.getElementById('module-template').innerHTML;
                const html = template
                    .replace(/__MID__/g, moduleIndex)
                    .replace(/__MID_DISPLAY__/g, moduleIndex + 1);
                
                const wrapper = document.createElement('div');
                wrapper.innerHTML = html;
                const moduleEl = wrapper.firstElementChild;

                moduleEl.querySelector('.add-content').addEventListener('click', () => {
                    addContent(moduleEl, moduleIndex);
                });

                moduleEl.querySelector('.remove-module').addEventListener('click', () => {
                    moduleEl.classList.add('scale-95', 'opacity-0');
                    setTimeout(() => {
                        moduleEl.remove();
                        updateModuleCount();
                    }, 200);
                });

                moduleEl.querySelector('.toggle-module').addEventListener('click', function() {
                    const body = moduleEl.querySelector('.module-body');
                    const icon = this.querySelector('svg');
                    body.style.maxHeight = body.style.maxHeight ? null : body.scrollHeight + 'px';
                    icon.style.transform = body.style.maxHeight ? 'rotate(180deg)' : 'rotate(0deg)';
                });

                moduleContainer.appendChild(moduleEl);
                animateElement(moduleEl);
                moduleIndex++;
                updateModuleCount();
            };

            const validateForm = (e) => {
                e.preventDefault();
                
                const title = document.getElementById('title').value.trim();
                const description = document.getElementById('description').value.trim();
                const modules = document.querySelectorAll('.module');

                if (!title || !description) {
                    Swal.fire({
                        title: 'Required Fields Missing',
                        text: 'Please fill in all required fields',
                        icon: 'warning',
                        background: '#1F2937',
                        color: '#fff',
                        confirmButtonColor: '#4F46E5'
                    });
                    return;
                }

                if (modules.length === 0) {
                    Swal.fire({
                        title: 'No Modules Added',
                        text: 'Please add at least one module to your course',
                        icon: 'warning',
                        background: '#1F2937',
                        color: '#fff',
                        confirmButtonColor: '#4F46E5'
                    });
                    return;
                }

                courseForm.submit();
            };

            featureVideoInput.addEventListener('change', (e) => handleVideoPreview(e.target.files[0]));
            addModuleBtn.addEventListener('click', renderModule);
            courseForm.addEventListener('submit', validateForm);

            updateModuleCount();
        })();
    </script>
</body>
</html>
