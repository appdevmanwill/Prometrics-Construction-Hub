<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Jobs\SendInquiryToFormSubmit;
use App\Models\Project;
use App\Models\Inquiry;

class PageController extends Controller
{
    public function home()
    {
        $featuredProjects = \App\Models\Project::where('is_featured', true)->latest()->take(3)->get();
        $services = \App\Models\Service::where('is_active', true)->take(6)->get();
        $teamMembers = \App\Models\TeamMember::where('is_visible', true)->orderBy('order')->get();
        return view('pages.home', compact('featuredProjects', 'services', 'teamMembers'));
    }

    public function about()
    {
        $founder = \App\Models\TeamMember::where('is_visible', true)->orderBy('order')->first();
        return view('pages.about', compact('founder'));
    }

    public function services()
    {
        $services = \App\Models\Service::where('is_active', true)->get();
        return view('pages.services', compact('services'));
    }

    public function projects()
    {
        $projects = Project::latest()->paginate(9);
        return view('pages.projects', compact('projects'));
    }

    public function showProject(Project $project)
    {
        $project->load('images');
        return view('pages.project-detail', compact('project'));
    }

    public function rentals()
    {
        return view('pages.rentals');
    }

    public function calculators()
    {
        return view('pages.calculators');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function adminLogin()
    {
        return redirect()->route('login');
    }

    public function sitemap()
    {
        $settings = \App\Models\SiteSetting::current();
        $base = rtrim(config('app.url'), '/');
        $lastmod = now()->toAtomString();

        $paths = collect([
            '/',
            '/about',
            '/contact',
            '/quote',
        ]);

        if ($settings->show_services) {
            $paths->push('/services');
        }
        if ($settings->show_projects) {
            $paths->push('/projects');
        }
        if ($settings->show_rentals) {
            $paths->push('/rentals');
        }
        if ($settings->show_estimator) {
            $paths->push('/calculators');
        }

        $urls = $paths->map(fn (string $path) => ['loc' => $base . $path, 'lastmod' => $lastmod]);

        if ($settings->show_projects) {
            Project::query()
                ->latest('updated_at')
                ->limit(1000)
                ->get(['id', 'updated_at'])
                ->each(fn (Project $project) => $urls->push([
                    'loc' => route('projects.show', ['project' => $project]),
                    'lastmod' => $project->updated_at?->toAtomString() ?? $lastmod,
                ]));
        }

        return response()
            ->view('sitemap', ['urls' => $urls], 200)
            ->header('Content-Type', 'application/xml');
    }

    public function robots()
    {
        $lines = [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin/',
            'Disallow: /login',
            '',
            'Sitemap: ' . route('sitemap'),
        ];

        return response(implode(PHP_EOL, $lines), 200, ['Content-Type' => 'text/plain']);
    }

    public function login()
    {
        return view('auth.login');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (auth()->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('admin');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    public function submitContact(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:40',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
            'website' => 'nullable|prohibited',
        ]);
        unset($validated['website']);

        $inquiry = Inquiry::create($validated);
        $this->sendInquiryMail($inquiry, 'General Inquiry');

        return back()->with('success', 'Your message has been sent successfully. Our team will contact you shortly.');
    }

    public function quote()
    {
        return view('pages.quote');
    }

    public function submitQuote(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:40',
            'company' => 'nullable|string|max:255',
            'project_type' => 'required|string|max:255',
            'budget_range' => 'required|string|max:255',
            'timeline' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'services' => 'required|array|max:20',
            'services.*' => 'string|max:255',
            'message' => 'required|string|max:5000',
            'website' => 'nullable|prohibited',
        ]);

        $servicesList = implode(', ', $validated['services']);
        
        $messageBody = "Project Scope & Details:\n" . 
                       $validated['message'] . "\n\n" .
                       "--------------------------------------------------\n" .
                       "Project Metadata:\n" .
                       "--------------------------------------------------\n" .
                       "Project Type: " . $validated['project_type'] . "\n" .
                       "Estimated Budget: " . $validated['budget_range'] . "\n" .
                       "Target Timeline: " . $validated['timeline'] . "\n" .
                       "Site Location: " . $validated['location'] . "\n" .
                       "Selected Services: " . $servicesList . "\n" .
                       "Company Name: " . ($validated['company'] ?? 'N/A') . "\n";

        $inquiry = Inquiry::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'subject' => 'Quote Request: ' . $validated['project_type'],
            'message' => $messageBody,
        ]);
        $this->sendInquiryMail($inquiry, 'Quote Request');

        return back()->with('success', 'Your quote request has been submitted successfully. Our estimation team will review your specifications and contact you shortly.');
    }

    public function submitRental(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'company' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'duration' => 'required|integer|min:1',
            'message_type' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
            'website' => 'nullable|prohibited',
        ]);

        $inquiry = Inquiry::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'subject' => 'Rental/Hiring Request: ' . $validated['message_type'],
            'message' => $validated['message'],
        ]);
        $this->sendInquiryMail($inquiry, 'Rental/Hiring Request');

        return back()->with('success', 'Your rental request has been submitted successfully. Our operations team will contact you shortly.');
    }

    /**
     * Delivery is queued so form submissions return instantly; the database
     * queue worker forwards each inquiry to its FormSubmit inbox.
     */
    private function sendInquiryMail(Inquiry $inquiry, string $type): void
    {
        SendInquiryToFormSubmit::dispatch($inquiry, $type);
    }
}
