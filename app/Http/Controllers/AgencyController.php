<?php

namespace App\Http\Controllers;

use App\Models\FacultyMember;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class AgencyController extends Controller
{
    private function getTeamMembers(?int $limit = null): Collection
    {
        if (Schema::hasTable('faculty_members')) {
            $query = FacultyMember::query()
                ->where('is_active', true)
                ->orderBy('display_order')
                ->orderBy('id');

            if ($limit !== null) {
                $query->take($limit);
            }

            $rows = $query->get();
            if ($rows->isNotEmpty()) {
                return $rows->map(function (FacultyMember $m) {
                    $parts = preg_split('/\s+/', trim($m->name)) ?: [$m->name];
                    $initials = count($parts) >= 2
                        ? strtoupper(substr($parts[0], 0, 1) . substr($parts[1], 0, 1))
                        : strtoupper(substr($parts[0], 0, 2));

                    return [
                        'name' => $m->name,
                        'role' => $m->designation,
                        'photo' => $m->photo,
                        'initials' => $initials,
                    ];
                });
            }
        }

        $fallback = collect(config('trysocio.team', []));
        return $limit !== null ? $fallback->take($limit) : $fallback;
    }

    public function home(): View
    {
        $data = config('trysocio');
        $featuredServices = collect($data['services'])->filter(fn (array $s) => $s['featured'])->values();
        $otherServices = collect($data['services'])->reject(fn (array $s) => $s['featured'])->values();

        return view('pages.home', [
            'brand' => $data['brand'],
            'about' => $data['about'],
            'workflow' => $data['workflow'],
            'theory' => $data['three_point_theory'],
            'pillars' => $data['growth_pillars'],
            'featuredServices' => $featuredServices,
            'otherServices' => $otherServices,
            'allServices' => collect($data['services'])->values(),
            'team' => $this->getTeamMembers(8),
            'testimonials' => $data['testimonials'],
            'blogs' => $data['blogs'],
            'locations' => $data['locations'],
            'academy' => $data['academy'],
        ]);
    }

    public function about(): View
    {
        $data = config('trysocio');

        return view('pages.about', [
            'about' => $data['about'],
            'theory' => $data['three_point_theory'],
            'pillars' => $data['growth_pillars'],
            'team' => $this->getTeamMembers(8),
            'locations' => $data['locations'],
        ]);
    }

    public function services(): View
    {
        $data = config('trysocio');
        $grouped = collect($data['services'])->groupBy('category');

        return view('pages.services.index', [
            'groupedServices' => $grouped,
            'workflow' => $data['workflow'],
        ]);
    }

    public function serviceShow(string $slug): View
    {
        $services = config('trysocio.services');
        abort_unless(isset($services[$slug]), 404);

        $service = $services[$slug];
        $related = collect($services)
            ->reject(fn (array $item) => $item['slug'] === $slug)
            ->take(3)
            ->values();

        return view('pages.services.show', [
            'service' => $service,
            'related' => $related,
            'allServices' => collect($services)->values(),
        ]);
    }

    public function team(): View
    {
        return view('pages.team', [
            'team' => $this->getTeamMembers(),
            'about' => config('trysocio.about'),
        ]);
    }

    public function training(): View
    {
        return view('pages.training', [
            'academy' => config('trysocio.academy'),
            'brand' => config('trysocio.brand'),
        ]);
    }

    public function locationShow(string $city): View
    {
        $locations = config('trysocio.locations');
        abort_unless(isset($locations[$city]), 404);

        return view('pages.location', [
            'location' => $locations[$city],
            'allLocations' => $locations,
            'testimonials' => config('trysocio.testimonials'),
            'team' => $this->getTeamMembers(8),
        ]);
    }

    public function contact(): View
    {
        return view('pages.contact', [
            'locations' => config('trysocio.locations'),
            'services' => collect(config('trysocio.services'))->values(),
            'brand' => config('trysocio.brand'),
        ]);
    }
}
