<?php
namespace App\Controllers;

require_once __DIR__ . '/../Database/Database.php';
require_once __DIR__ . '/../Models/Reports.php';

use App\Database\Database;
use App\Models\Reports;
use Dompdf\Dompdf;

class ReportsController
{

    private $reports;

    public function __construct()
    {
        $pdo = Database::getConnection();
        $this->reports = new Reports($pdo);
    }


    public function index()
    {
        $pageTitle = 'Reports';

        $periodRevenue = [];
        $salesTrend = [];

        
        if(isset($_GET['start_date']) && isset($_GET['end_date'])){
            $periodRevenue = $this->reports->totalPeriodRevenue(
                $_GET['start_date'],
                $_GET['end_date']
            );

            $totalSales = $this->reports->totalSales(
                $_GET['start_date'],
                $_GET['end_date']
            );

            $productSold = $this->reports->productSold(
                $_GET['start_date'],
                $_GET['end_date']
            );

            $averageAmount = $this->reports->averageAmount(
                $_GET['start_date'],
                $_GET['end_date']
            );

            $bestSellingProds = $this->reports->bestSellingProd(
                $_GET['start_date'],
                $_GET['end_date']
            );

            $inventoryStatus = $this->reports->inventoryStatus(
                $_GET['start_date'],
                $_GET['end_date']
            );

            $salesTrend = $this->reports->salesTrend(
                $_GET['start_date'],
                $_GET['end_date']
            );

            $paymentMethods = $this->reports->paymentMethods(
                $_GET['start_date'],
                $_GET['end_date']
            );

            $transactionCount = $this->reports->transactionCount(
                $_GET['start_date'],
                $_GET['end_date']
            );

            // percentage calculations
           if($transactionCount['total_transactions'] > 0){

               foreach($paymentMethods as $key => $method){

                    $paymentMethods[$key]['percentage'] =
                        ($method['usage_count'] / $transactionCount['total_transactions']) * 100;

                }

            }
        }

        require __DIR__ . '/../Pages/Reports.php';

    }

   public function pdf()
{
    $startDate = '';
    $endDate = '';

    $periodRevenue = [];
    $salesTrend = [];

    if(isset($_GET['start_date']) && isset($_GET['end_date'])){

        $startDate = $_GET['start_date'];
        $endDate = $_GET['end_date'];

          $periodRevenue = $this->reports->totalPeriodRevenue(
                $_GET['start_date'],
                $_GET['end_date']
            );

            $totalSales = $this->reports->totalSales(
                $_GET['start_date'],
                $_GET['end_date']
            );

            $productSold = $this->reports->productSold(
                $_GET['start_date'],
                $_GET['end_date']
            );

            $averageAmount = $this->reports->averageAmount(
                $_GET['start_date'],
                $_GET['end_date']
            );

            $bestSellingProds = $this->reports->bestSellingProd(
                $_GET['start_date'],
                $_GET['end_date']
            );

            $inventoryStatus = $this->reports->inventoryStatus(
                $_GET['start_date'],
                $_GET['end_date']
            );

            $salesTrend = $this->reports->salesTrend(
                $_GET['start_date'],
                $_GET['end_date']
            );

            $paymentMethods = $this->reports->paymentMethods(
                $_GET['start_date'],
                $_GET['end_date']
            );

            $transactionCount = $this->reports->transactionCount(
                $_GET['start_date'],
                $_GET['end_date']
            );

            // percentage calculations
           if($transactionCount['total_transactions'] > 0){

               foreach($paymentMethods as $key => $method){

                    $paymentMethods[$key]['percentage'] =
                        ($method['usage_count'] / $transactionCount['total_transactions']) * 100;

                }

            };
        };     


    ob_start();

    require __DIR__ . '/../Pages/ReportPdf.php';

    $html = ob_get_clean();

    $dompdf = new Dompdf();

    $dompdf->loadHtml($html);

    $dompdf->setPaper('A4', 'portrait');

    $dompdf->render();

    $dompdf->stream(
        'sales-report.pdf',
        ['Attachment' => false]
    );
}
    
}