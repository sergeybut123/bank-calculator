<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Result;
use Illuminate\Support\Facades\Mail;

class CalculatorController extends Controller
{
    public function calculate(Request $request)
    {
        $type = $request->type;

        if ($type == 'mortgage') $rate = 9.6;
        elseif ($type == 'auto') $rate = 3.5;
        else $rate = 14.5;

        $S = (float)$request->amount;
        $years = (int)$request->years;

        $monthlyRate = $rate / 12 / 100;
        $months = $years * 12;

        $totalRate = pow(1 + $monthlyRate, $months);

        $payment = $S * $monthlyRate * $totalRate / ($totalRate - 1);
        $income = $payment * 2.5;

        Result::create([
            'type' => $type,
            'amount' => $S,
            'rate' => $rate,
            'years' => $years,
            'monthly_payment' => $payment,
            'email' => $request->email
        ]);

        if ($request->email) {
            Mail::raw("Платёж: $payment руб/мес\nДоход: $income", function ($msg) use ($request) {
                $msg->to($request->email)->subject('Результат расчета');
            });
        }

        return response()->json([
            'payment' => round($payment),
            'income' => round($income)
        ]);
    }
}