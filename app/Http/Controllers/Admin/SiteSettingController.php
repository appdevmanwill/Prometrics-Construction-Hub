<?php
 
 namespace App\Http\Controllers\Admin;
 
 use App\Http\Controllers\Controller;
 use Illuminate\Http\Request;
 use App\Traits\Auditable;
 use App\Models\SiteSetting;
 use App\Models\SeoMeta;
 use Illuminate\Support\Facades\Storage;
 
 class SiteSettingController extends Controller
 {
     use Auditable;
 
     public function index()
    {
        $settings = SiteSetting::current();
        $seoMetas = $this->syncSeoPageDefinitions();

        return view('admin.settings.index', compact('settings', 'seoMetas'));
    }

    public function toggle(Request $request)
     {
         $request->validate(['field' => 'required|string']);
         $field = $request->field;
         
         $allowedFields = ['show_hero', 'show_estimator', 'show_projects', 'show_services', 'show_rentals', 'show_team', 'show_testimonials', 'show_contact_form', 'show_footer', 'registration_open', 'maintenance_mode'];
         
         if (!in_array($field, $allowedFields)) {
             return response()->json(['success' => false, 'message' => 'Invalid field.'], 400);
         }
 
         $setting = SiteSetting::current();
         $setting->$field = !$setting->$field;
         $setting->save();
 
         $state = $setting->$field ? 'ENABLED' : 'DISABLED';
         $this->audit("TOGGLED_{$field}", "System setting '{$field}' was {$state} by administrator.");
 
         return response()->json(['success' => true, 'state' => $setting->$field]);
     }
 
     public function update(Request $request)
     {
         $setting = SiteSetting::current();
         
         $data = $request->validate([
             'site_name' => 'nullable|string|max:255',
             'primary_color' => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
             'secondary_color' => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
             'accent_color' => 'nullable|string|regex:/^#[0-9A-Fa-f]{6}$/',
             'font_family' => 'nullable|string|in:Inter,Outfit,Roboto,Space Grotesk',
             'login_welcome_title' => 'nullable|string|max:255',
             'login_welcome_message' => 'nullable|string|max:1000',
             'contact_email' => 'nullable|email|max:255',
             'contact_phone' => 'nullable|string|max:50',
             'contact_address' => 'nullable|string|max:1000',
             'meta_title' => 'nullable|string|max:255',
             'meta_description' => 'nullable|string|max:500',
             'meta_keywords' => 'nullable|string|max:255',
             'analytics_id' => 'nullable|string|max:50',
             'currency_symbol' => 'nullable|string|max:10',
             'timezone' => 'nullable|string|in:Africa/Lagos,UTC',
             'maintenance_message' => 'nullable|string|max:1000',
             'logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
             'favicon' => 'nullable|image|mimes:png,ico,jpg,jpeg,webp|max:1024',
             'login_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
             'seo_pages' => 'nullable|array',
             'seo_pages.*.meta_title' => 'nullable|string|max:255',
             'seo_pages.*.meta_description' => 'nullable|string|max:500',
             'seo_pages.*.meta_keywords' => 'nullable|string|max:255',
             'seo_og_images' => 'nullable|array',
             'seo_og_images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
         ]);

         $seoPages = $data['seo_pages'] ?? [];
         unset($data['logo'], $data['favicon'], $data['login_image'], $data['seo_pages'], $data['seo_og_images']);
 
         if ($request->hasFile('logo')) {
             $data['logo_path'] = $request->file('logo')->store('branding', 'public');
         }
 
         if ($request->hasFile('favicon')) {
             $data['favicon_path'] = $request->file('favicon')->store('branding', 'public');
         }

         if ($request->hasFile('login_image')) {
             $data['login_image_path'] = $request->file('login_image')->store('branding', 'public');
         }
 
         $setting->update($data);
         $this->updateSeoPages($request, $seoPages);
 
         $this->audit("UPDATED_SITE_SETTINGS", "Administrator updated general site settings.");
 
         return back()->with('success', 'Settings updated successfully.');
     }

     private function syncSeoPageDefinitions()
     {
         foreach (SeoMeta::pageDefinitions() as $pageKey => $definition) {
             $meta = SeoMeta::firstOrCreate(['page_key' => $pageKey], $definition);
             $meta->fill($definition)->save();
         }

         return SeoMeta::query()->orderBy('id')->get();
     }

     private function updateSeoPages(Request $request, array $seoPages): void
     {
         foreach ($seoPages as $id => $data) {
             $meta = SeoMeta::find($id);

             if (!$meta) {
                 continue;
             }

             if ($request->hasFile("seo_og_images.$id")) {
                 if ($meta->og_image_path) {
                     Storage::disk('public')->delete($meta->og_image_path);
                 }

                 $data['og_image_path'] = $request->file("seo_og_images.$id")->store('seo', 'public');
             }

             $meta->update($data);
         }
     }
 }
