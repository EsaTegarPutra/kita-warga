<?php

namespace App\Http\Controllers;

use App\Models\BaganLanding;
use App\Models\BannerLanding;
use App\Models\Board;
use App\Models\CashTransaction;
use App\Models\EventLanding;
use App\Models\FamilyCard;
use App\Models\GalleryLanding;
use App\Models\GeneralLanding;
use App\Models\Population;
use App\Models\ProfileLanding;
use App\Models\SupportingDocument;
use App\Models\Visitor;
use Carbon\Carbon;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        // $generalLanding = GeneralLanding::first();
        $banners = BannerLanding::latest()->take(6)->get();
        $galleries = GalleryLanding::latest()->take(6)->get();
        $events = EventLanding::latest()->take(6)->get();

        $todayVisitors = Visitor::where('visit_date', now()->toDateString())->count();
        return view('landing.home', compact('banners', 'galleries', 'events', 'todayVisitors'));
    }

    public function profile()
    {
        $profileLanding = ProfileLanding::first();
        $bagans = BaganLanding::all();
        $boards = Board::all();
        return view('landing.content.profile', compact('profileLanding', 'bagans', 'boards'));

    }
    public function event()
    {
        $events = EventLanding::all();
        return view('landing.content.event', compact('events'));
    }

    public function infographic()
    {
        $families = FamilyCard::count();
        $populations = Population::count();

        // Tambahan data untuk infografis yang lebih detail
        $male = Population::where('gender', 'L')->count();
        $female = Population::where('gender', 'P')->count();

        $totalIncome = CashTransaction::where('type', 'income')->sum('amount');
        $totalExpense = CashTransaction::where('type', 'expense')->sum('amount');
        $totalBalance = $totalIncome - $totalExpense;

        $today = Carbon::today();

        $children = Population::whereRaw("DATE_PART('year', AGE(birth_date)) BETWEEN 0 AND 14")->count();
        $productive = Population::whereRaw("DATE_PART('year', AGE(birth_date)) BETWEEN 15 AND 64")->count();
        $elderly = Population::whereRaw("DATE_PART('year', AGE(birth_date)) >= 65")->count();

        $totalAgePopulation = $children + $productive + $elderly;

        // Hindari division by zero
        $childrenPercent = $totalAgePopulation ? round(($children / $totalAgePopulation) * 100) : 0;
        $productivePercent = $totalAgePopulation ? round(($productive / $totalAgePopulation) * 100) : 0;
        $elderlyPercent = $totalAgePopulation ? round(($elderly / $totalAgePopulation) * 100) : 0;

        return view('landing.content.infographic', compact('families', 'populations', 'male', 'female', 'totalBalance', 'totalExpense', 'totalIncome', 'childrenPercent', 'productivePercent', 'elderlyPercent'));
    }

    public function document()
    {
        $documents = SupportingDocument::orderBy('id', 'desc')->get();
        return view('landing.content.document', compact('documents'));
    }
}
