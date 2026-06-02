<?php

namespace App\Http\Controllers;

use App\Models\Sales;
use App\Models\Product;
use App\Models\Purchase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class ReportController extends Controller
{
    public function index()
    {
        $title = "Generate Reports";
        return view('reports.reports', compact('title'));
    }

    // public function getData(Request $request)
    // {
    //     $request->validate([
    //         'from_date' => 'required|date',
    //         'to_date' => 'required|date',
    //         'resource' => 'required',
    //     ]);

    //     $from_date = $request->from_date;
    //     $to_date = $request->to_date;
    //     $resource = $request->resource;

    //     // Process data
    //     if ($resource == 'sales') {
    //         $sales = Sales::whereBetween(DB::raw('DATE(created_at)'), [$from_date, $to_date])->get();
    //         $total_sales = $sales->count();
    //         $total_cash = $sales->sum('total_price');

    //         // Store in session
    //         return redirect()->route('reports.result')->with([
    //             'resource' => 'sales',
    //             'sales' => $sales,
    //             'total_sales' => $total_sales,
    //             'total_cash' => $total_cash,
    //             'title' => 'Sales Reports',
    //         ]);
    //     }

    //     if ($resource == 'products') {
    //         $products = Product::whereBetween(DB::raw('DATE(created_at)'), [$from_date, $to_date])->get();
    //         return redirect()->route('reports.result')->with([
    //             'resource' => 'products',
    //             'products' => $products,
    //             'title' => 'Products Reports',
    //         ]);
    //     }

    //     if ($resource == 'purchases') {
    //         $purchases = Purchase::whereBetween(DB::raw('DATE(created_at)'), [$from_date, $to_date])->get();
    //         return redirect()->route('reports.result')->with([
    //             'resource' => 'purchases',
    //             'purchases' => $purchases,
    //             'title' => 'Purchases Reports',
    //         ]);
    //     }

    //     return redirect()->back()->with('error', 'Invalid resource selected');
    // }

    public function getData(Request $request)
{
    $request->validate([
        'from_date' => 'required|date',
        'to_date' => 'required|date',
        'resource' => 'required',
    ]);

    $from_date = $request->from_date;
    $to_date = $request->to_date;
    $resource = $request->resource;

    // Initialize data array
    $data = [
        'from_date' => $from_date,
        'to_date' => $to_date,
        'resource' => $resource,
        'title' => ucfirst($resource) . ' Reports',
    ];

    // Fetch data based on resource
    switch ($resource) {
        case 'sales':
            $data['sales'] = Sales::whereBetween(DB::raw('DATE(created_at)'), [$from_date, $to_date])->get();
            $data['total_sales'] = $data['sales']->count();
            $data['total_cash'] = $data['sales']->sum('total_price');
            break;

        case 'products':
            $data['products'] = Product::whereBetween(DB::raw('DATE(created_at)'), [$from_date, $to_date])->get();
            break;

        case 'purchases':
            $data['purchases'] = Purchase::whereBetween(DB::raw('DATE(created_at)'), [$from_date, $to_date])->get();
            break;

        default:
            return redirect()->back()->with('error', 'Invalid resource selected');
    }

    // Return data to the view
    return view('reports.reports', $data);
}


    public function result()
    {
        return view('reports.reports');
    }
}
