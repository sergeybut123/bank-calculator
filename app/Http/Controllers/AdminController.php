<?php

namespace App\Http\Controllers;

use App\Result;

class AdminController extends Controller
{
    public function index()
    {
        $results = Result::all();
        return view('admin', compact('results'));
    }

    public function export()
    {
        $results = Result::all();

        $csv = "type,amount,years,rate,payment,email\n";

        foreach ($results as $r) {
            $csv .= "{$r->type},{$r->amount},{$r->years},{$r->rate},{$r->monthly_payment},{$r->email}\n";
        }

        return response($csv)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename=\"results.csv\"");
    }
}