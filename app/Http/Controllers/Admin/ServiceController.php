<?php
 
 namespace App\Http\Controllers\Admin;
 
 use App\Http\Controllers\Controller;
 use App\Models\Service;
 use Illuminate\Http\Request;
 use Illuminate\Support\Str;
 use App\Traits\Auditable;
 
 class ServiceController extends Controller
 {
     use Auditable;
 
     public function index()
     {
         $services = Service::all();
         return view('admin.services.index', compact('services'));
     }
 
     public function create()
     {
         return view('admin.services.create');
     }
 
     public function store(Request $request)
     {
         $validated = $request->validate([
             'title' => 'required|string|max:255',
             'icon' => 'nullable|string|in:structural-engineering,heavy-civil-works,design-build,equipment,safety,planning',
             'description' => 'nullable|string',
             'features' => 'nullable|array',
             'features.*' => 'string|max:255',
             'is_active' => 'boolean',
         ]);
 
         $validated['slug'] = Str::slug($validated['title']);
         $validated['is_active'] = $request->has('is_active');
 
         $service = Service::create($validated);
 
         $this->audit("CREATED_SERVICE", "Service '{$service->title}' was created.");
 
         return redirect()->route('admin.services.index')->with('success', 'Service created successfully.');
     }
 
     public function edit(Service $service)
     {
         return view('admin.services.edit', compact('service'));
     }
 
     public function update(Request $request, Service $service)
     {
         $validated = $request->validate([
             'title' => 'required|string|max:255',
             'icon' => 'nullable|string|in:structural-engineering,heavy-civil-works,design-build,equipment,safety,planning',
             'description' => 'nullable|string',
             'features' => 'nullable|array',
             'features.*' => 'string|max:255',
             'is_active' => 'boolean',
         ]);
 
         $validated['slug'] = Str::slug($validated['title']);
         $validated['is_active'] = $request->has('is_active');
 
         $service->update($validated);
 
         $this->audit("UPDATED_SERVICE", "Service '{$service->title}' was updated.");
 
         return redirect()->route('admin.services.index')->with('success', 'Service updated successfully.');
     }
 
     public function destroy(Service $service)
     {
         $title = $service->title;
         $service->delete();
 
         $this->audit("DELETED_SERVICE", "Service '{$title}' was deleted.");
 
         return redirect()->route('admin.services.index')->with('success', 'Service deleted successfully.');
     }
 }
