<?php
 
 namespace App\Http\Controllers\Admin;
 
 use App\Http\Controllers\Controller;
 use App\Models\Project;
 use App\Models\ProjectImage;
 use Illuminate\Http\Request;
 use Illuminate\Support\Str;
 use Illuminate\Support\Facades\Storage;
 use App\Traits\Auditable;
 
 class ProjectController extends Controller
 {
     use Auditable;
 
     public function index()
     {
         $projects = Project::latest()->get();
         return view('admin.projects.index', compact('projects'));
     }
 
     public function create()
     {
         return view('admin.projects.create');
     }
 
     public function store(Request $request)
     {
         $validated = $request->validate([
             'title' => 'required|string|max:255',
             'category' => 'nullable|string|max:255',
             'location' => 'nullable|string|max:255',
             'completion_date' => 'nullable|date',
             'description' => 'nullable|string|max:10000',
             'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
             'gallery_images' => 'nullable|array|max:8',
             'gallery_images.*' => 'image|mimes:jpg,jpeg,png,webp|max:4096',
             'is_featured' => 'boolean',
         ]);
 
         unset($validated['gallery_images']);
         $validated['slug'] = $this->uniqueSlug($validated['title']);
         $validated['is_featured'] = $request->has('is_featured');
 
         if ($request->hasFile('image')) {
             $path = $request->file('image')->store('projects', 'public');
             $validated['image_path'] = $path;
         }
 
         $project = Project::create($validated);
         $this->storeGalleryImages($request, $project);
 
         $this->audit("CREATED_PROJECT", "Project '{$project->title}' was created.");
 
         return redirect()->route('admin.projects.index')->with('success', 'Project created successfully.');
     }
 
     public function edit(Project $project)
     {
         return view('admin.projects.edit', compact('project'));
     }
 
     public function update(Request $request, Project $project)
     {
         $validated = $request->validate([
             'title' => 'required|string|max:255',
             'category' => 'nullable|string|max:255',
             'location' => 'nullable|string|max:255',
             'completion_date' => 'nullable|date',
             'description' => 'nullable|string|max:10000',
             'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
             'gallery_images' => 'nullable|array|max:8',
             'gallery_images.*' => 'image|mimes:jpg,jpeg,png,webp|max:4096',
             'delete_gallery_images' => 'nullable|array',
             'delete_gallery_images.*' => 'integer|exists:project_images,id',
             'is_featured' => 'boolean',
         ]);
 
         unset($validated['gallery_images'], $validated['delete_gallery_images']);
         $validated['slug'] = $this->uniqueSlug($validated['title'], $project->id);
         $validated['is_featured'] = $request->has('is_featured');
 
         if ($request->hasFile('image')) {
             if ($project->image_path) {
                 Storage::disk('public')->delete($project->image_path);
             }
             $path = $request->file('image')->store('projects', 'public');
             $validated['image_path'] = $path;
         }
 
         $project->update($validated);
         $this->deleteGalleryImages($request, $project);
         $this->storeGalleryImages($request, $project);
 
         $this->audit("UPDATED_PROJECT", "Project '{$project->title}' was updated.");
 
         return redirect()->route('admin.projects.index')->with('success', 'Project updated successfully.');
     }
 
     public function destroy(Project $project)
     {
         $title = $project->title;
         if ($project->image_path) {
             Storage::disk('public')->delete($project->image_path);
         }
         foreach ($project->images as $image) {
             Storage::disk('public')->delete($image->path);
         }
         $project->delete();
 
         $this->audit("DELETED_PROJECT", "Project '{$title}' was deleted.");
 
         return redirect()->route('admin.projects.index')->with('success', 'Project deleted successfully.');
     }

     private function uniqueSlug(string $title, ?int $ignoreId = null): string
     {
         $base = Str::slug($title);
         $slug = $base;
         $counter = 2;

         while (Project::where('slug', $slug)
             ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
             ->exists()) {
             $slug = "{$base}-{$counter}";
             $counter++;
         }

         return $slug;
     }

     private function storeGalleryImages(Request $request, Project $project): void
     {
         if (!$request->hasFile('gallery_images')) {
             return;
         }

         $nextOrder = (int) $project->images()->max('sort_order') + 1;

         foreach ($request->file('gallery_images') as $file) {
             ProjectImage::create([
                 'project_id' => $project->id,
                 'path' => $file->store('projects/gallery', 'public'),
                 'sort_order' => $nextOrder++,
             ]);
         }
     }

     private function deleteGalleryImages(Request $request, Project $project): void
     {
         $ids = $request->input('delete_gallery_images', []);

         if (!$ids) {
             return;
         }

         $images = $project->images()->whereIn('id', $ids)->get();

         foreach ($images as $image) {
             Storage::disk('public')->delete($image->path);
             $image->delete();
         }
     }
 }
