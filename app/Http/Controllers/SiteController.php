<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! IronPeak will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'residential-roll-off' => [
                'title' => 'Residential Roll-Off',
                'summary' => 'Driveway-friendly 10–20 yard dumpsters for garage, attic, and estate cleanouts.',
                'body' => 'IronPeak places protected residential roll-offs with boards under the rails, clear load guidelines, and flexible haul windows. Ideal for Denver and Aurora homeowners clearing basements, sheds, and remodel debris without a trip to the landfill.',
                'image' => 'https://images.unsplash.com/photo-1604187351574-c75ca79f5807?auto=format&fit=crop&w=1600&q=80',
            ],
            'construction-debris' => [
                'title' => 'Construction Debris Containers',
                'summary' => 'Jobsite roll-offs sized for lumber, drywall, flooring, and mixed remodel waste.',
                'body' => 'GCs and remodel crews get scheduled drops, mid-project swaps, and tonnage tracking that matches the bid. We stage containers so trades can work around them — not climb over them.',
                'image' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1600&q=80',
            ],
            'commercial-dumpsters' => [
                'title' => 'Commercial Dumpster Service',
                'summary' => 'Project and recurring dumpsters for retail, multifamily, and light industrial sites.',
                'body' => 'Property managers across the Front Range use IronPeak for tenant turnover piles, common-area cleanouts, and contractor staging. We coordinate with site superintendents on access gates and quiet hours.',
                'image' => 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=1600&q=80',
            ],
            'home-cleanout' => [
                'title' => 'Home Cleanout & Renovation',
                'summary' => 'Short-term rentals for kitchen remodels, flooring tear-outs, and whole-home resets.',
                'body' => 'Tell us the room count and debris mix — we recommend a size that fits the driveway and the landfill rules. Boards, lids when available, and same-week haul-offs keep neighbors happy.',
                'image' => 'https://images.unsplash.com/photo-1581578731548-c64695cc6952?auto=format&fit=crop&w=1600&q=80',
            ],
            'concrete-dirt-bins' => [
                'title' => 'Concrete & Dirt Bins',
                'summary' => 'Heavy-material containers for concrete, asphalt chunks, brick, and clean fill dirt.',
                'body' => 'Heavy loads need lower fill lines and stronger containers. IronPeak quotes concrete and dirt separately so you are not surprised by weight overages — and we explain the fill line before the first shovel goes in.',
                'image' => 'https://images.unsplash.com/photo-1621905252507-b35492ae9794?auto=format&fit=crop&w=1600&q=80',
            ],
            'same-day-swap' => [
                'title' => 'Same-Day Swap & Haul',
                'summary' => 'Urgent swaps and final haul-offs when the jobsite cannot wait until tomorrow.',
                'body' => 'When a crew is buried in debris or a closing date is looming, call for same-day swap availability. Denver metro routes are prioritized by window and truck capacity — early calls win earlier slots.',
                'image' => 'https://images.unsplash.com/photo-1532996122724-e3c354a0b4bd?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
