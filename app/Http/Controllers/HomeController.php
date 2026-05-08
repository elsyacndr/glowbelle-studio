<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $services = Service::limit(6)->get();
        $totalCustomers = User::where('role', 'customer')->count();
        $totalBookings = Booking::count();
        $totalServices = Service::count();

        return view('customer.home', compact(
            'services',
            'totalCustomers',
            'totalBookings',
            'totalServices'
        ));
    }

    public function services()
    {
        $services = Service::paginate(12);
        return view('customer.services', compact('services'));
    }

    public function serviceDetail(Service $service)
    {
        return view('customer.service-detail', compact('service'));
    }
}
