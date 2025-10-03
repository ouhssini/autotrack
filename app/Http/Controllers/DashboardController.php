<?php
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Paper;
use App\Models\Type;
use App\Models\Vehicle;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {

        $stats = [
            'total_vehicles'   => Vehicle::count(),
            'total_types'      => Type::count(),
            'total_papers'     => Paper::count(),
            'total_categories' => Category::count(),
            'expiring_soon'   => Paper::whereBetween('expiry_date', [now(), now()->addDays(30)])->count(),
            'latest_vehicles' => Vehicle::with('category')->latest()->take(5)->get(),
            'latest_papers'   => Paper::with(['vehicle', 'type'])->latest()->take(5)->get(),
        ];

        return view('dashboard', compact('stats'));
    }
}
