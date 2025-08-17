<?php

namespace App\Http\Controllers\PDF;

use App\Http\Controllers\Controller;
use App\Models\Payroll;
use Mpdf\Mpdf;

class PayrollPdfController extends Controller
{
    public function printPayroll()
    {
        $data = Payroll::selectRaw('`date`, SUM(amount_due) as amount_due,COUNT(employee_id) as Number_employees ,SUM(paid_salary) as paid_salary')
        ->groupBy('date')
        ->get();
    
        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'default_font' => 'amiri',
            'autoLangToFont' => true,     
            'autoScriptToLang' => true,   
            'orientation' => 'P',         
        ]);

        $html = view('dashboard.pdf.payroll', compact('data'))->render();

        $mpdf->SetDirectionality('rtl');
        $mpdf->WriteHTML($html);

        return response($mpdf->Output('payroll.pdf', 'I'))
            ->header('Content-Type', 'application/pdf');
    }


    public function printPayrollData($date)
    {

        $payrollDate = Payroll::with('employee')->where('date','=',$date)->get();
        if(!$payrollDate){
            abort(403);
        }
        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'default_font' => 'amiri',
            'autoLangToFont' => true,     
            'autoScriptToLang' => true,   
            'orientation' => 'P',         
        ]);

        $html = view('dashboard.PDF.payrollDate', compact('payrollDate',"date"))->render();

        $mpdf->SetDirectionality('rtl');
        $mpdf->WriteHTML($html);

        return response($mpdf->Output('payroll.pdf', 'I'))
            ->header('Content-Type', 'application/pdf');
    }
}
