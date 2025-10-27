<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Module;
use App\Models\Content;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::with(['modules' => function($query) {
            $query->select('id', 'course_id', 'title');
        }])
        ->select('id', 'title', 'description', 'category', 'feature_video_path', 'created_at')
        ->latest()
        ->paginate(12);

        return view('courses.index', compact('courses'));
    }

    public function show(Course $course)
    {
        $cacheKey = "course.{$course->id}." . $course->updated_at->timestamp;
        
        $course = cache()->remember($cacheKey, 3600, function() use ($course) {
            return $course->load(['modules' => function ($query) {
                $query->orderBy('order')->with(['contents' => function ($query) {
                    $query->orderBy('order')->select('id', 'module_id', 'title', 'type', 'text', 'file', 'link', 'order');
                }])
                ->select('id', 'course_id', 'title', 'description', 'order');
            }]);
        });

        return view('courses.show', compact('course'))
            ->with('meta', [
                'title' => $course->title,
                'description' => $course->description
            ]);
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'nullable|string|max:255',
            'feature_video' => 'nullable|file|mimetypes:video/mp4,video/ogg,video/webm|max:51200', // 50MB
            'modules' => 'nullable|array',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        try {
            DB::beginTransaction();

            $courseData = $request->only(['title', 'description', 'category']);

            if ($request->hasFile('feature_video')) {
                $file = $request->file('feature_video');
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('courses/feature_videos', $filename, 'public');
                $courseData['feature_video_path'] = $path;
            }

            $course = Course::create($courseData);

            $modules = $request->input('modules', []);
            foreach ($modules as $mIndex => $mData) {
                if (empty($mData['title'])) continue;

                $moduleId = DB::table('modules')->insertGetId([
                    'course_id' => $course->id,
                    'title' => $mData['title'],
                    'description' => $mData['description'] ?? null,
                    'order' => $mData['order'] ?? $mIndex,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $contents = $mData['contents'] ?? [];
                foreach ($contents as $cIndex => $cData) {
                    $contentAttributes = [
                        'module_id' => $moduleId,
                        'type' => $cData['type'] ?? 'text',
                        'title' => $cData['title'] ?? null,
                        'text' => $cData['text'] ?? null,
                        'order' => $cData['order'] ?? $cIndex,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];

                    
                    $fileInputPath = "modules.$mIndex.contents.$cIndex.file";
                    if ($request->hasFile($fileInputPath)) {
                        $file = $request->file($fileInputPath);
                        $stored = $file->store("courses/{$course->id}", 'public');
                        if (($cData['type'] ?? '') === 'image') {
                            $contentAttributes['image_path'] = $stored;
                        } else if (($cData['type'] ?? '') === 'video') {
                            $contentAttributes['video_path'] = $stored;
                        } else {
                
                            $contentAttributes['video_path'] = $stored;
                        }
                    }

                    if (!empty($cData['link'])) {
                        $contentAttributes['link'] = $cData['link'];
                    }

                    Content::create($contentAttributes);
                }
            }

            DB::commit();

            return redirect()->route('courses.show', $course)->with('success', 'Course created successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to save course: '.$e->getMessage())->withInput();
        }
    }
}
