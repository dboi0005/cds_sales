<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once getcwd() .'/application/libraries/tpdf8/tcpdf.php';


class PDF extends TCPDF{ 

    public $imagePath;
    
    public function Header() {
        
        // Optional: Uncomment if you want to use header image
        $this->imagePath = dirname(__FILE__).'/images/';
        $this->Image( $this->imagePath.'header.jpg', 0, 0, $this->getPageWidth(), 0); 
        
        // Company Logo/Title - CEREBRO (Right aligned)
        // $this->SetXY(10, 10);
        // $this->SetFont('helvetica', 'B', 18);
        // $this->SetTextColor(0, 112, 192);
        // $this->Cell(0, 8, 'CEREBRO', 0, 1, 'R');
        
        // // DIAGNOSTICS SYSTEM subtitle
        // $this->SetFont('helvetica', '', 10);
        // $this->SetTextColor(0, 0, 0);
        // $this->Cell(0, 5, 'DIAGNOSTICS SYSTEM', 0, 1, 'R');
        
        // // Tagline
        // $this->SetFont('helvetica', 'I', 8);
        // $this->Cell(0, 4, 'Amplifying your Productivity', 0, 1, 'R');
        
        // // Add spacing after header
        // $this->Ln(3);
        
        // // Optional: Add a horizontal line separator
        // $this->SetDrawColor(0, 112, 192);
        // $this->SetLineWidth(0.5);
        // $this->Line(10, $this->GetY(), $this->getPageWidth() - 10, $this->GetY());
        
        $this->Ln(2);
    }



    public function Footer() {
        // Position at 20mm from bottom
        $this->SetY(-20);
        
        // Optional: Uncomment if you want to use footer image
        // $this->imagePath = dirname(__FILE__).'/images/';
        // $this->Image( $this->imagePath.'footer.jpg', 0, $this->getPageHeight() - 2.15, $this->getPageWidth(), 0);
        
        // Add a horizontal line separator
        $this->SetDrawColor(0, 112, 192);
        $this->SetLineWidth(0.5);
        $this->Line(10, $this->GetY(), $this->getPageWidth() - 10, $this->GetY());
        
        $this->Ln(2);
        
        // Footer Contact Information
        $this->SetFont('helvetica', 'B', 7);
        $this->SetTextColor(60, 60, 60);
        $this->Cell(0, 4, 'Unit D Diwana Powerlines, Zone 4 National Highway Quezon, Cagayan De Oro, Ncam Misamis Oriental 9000', 0, 1, 'L');
        $this->SetFont('helvetica', 'B', 7);
        $this->Cell(0, 4, 'Website: WWW.CEREBRODIAGNOSTICS.COM', 0, 1, 'L');
        $this->SetFont('helvetica', '', 7);
        $this->Cell(0, 4, '0955 175 6231 | (63) 992 1801 5025', 0, 1, 'L');
        
        // Page number
        $this->SetY(-5);
        $this->SetFont('helvetica', 'I', 7);
        $this->Cell(0, 3, 'Page ' . $this->getAliasNumPage() . ' of ' . $this->getAliasNbPages(), 0, 0, 'C');
    }
}

class M_report_service_report extends CI_Model {

      private $Tpdf;
	function __construct(){ 
		$this->load->database(); 
      $this->load->library('tcpdf/Pdf');
      $this->imagePath = dirname(__FILE__).'/images/';
   } 



private function Check_Image($pdf, $value, $x = 0, $y = 0, $w = 6, $h = 6, $isBox = false)
{
    // Use correct image path
    $this->imagePath = dirname(__FILE__) . '/images/';

    if ($isBox) {
        $imageFile = ($value === 1) ? 'checkbox.jpg' : 'box.jpg';
    } else {
        if ($value !==1) {
            return;
        }
        $imageFile = 'checked.png';
    }

    $file = $this->imagePath . $imageFile;

    // Optional safety check
    if (!file_exists($file)) {
        $pdf->SetTextColor(255, 0, 0);
        $pdf->Cell(0, 5, 'Missing image: ' . $file, 0, 1);
        return;
    }

    // Use +$x, +$y for clarity
    $pdf->Image($file, $pdf->GetX() + $x, $pdf->GetY() + $y, $w, $h);
}


   
    public function Index($id){
        
        $pdf = new PDF('P', 'mm', 'A4', true, 'UTF-8', false);

        // Set document information
        $pdf->SetTitle('Service Report');
        $pdf->SetSubject('Service Report');
        $pdf->SetKeywords('Service Report');

        // Enable header and footer
        $pdf->setPrintHeader(true);
        // $pdf->setPrintFooter(true);
        
        // Set margins - adjust top margin for header space
        $pdf->SetMargins(10, 35, 10);
        $pdf->SetAutoPageBreak(TRUE, 25);

        $pdf->AddPage();

        // Get data from database
        $query = $this->db->query("
            SELECT S.*, U.NAME, C.CUSTOMERNAME 
            FROM SERVICEREPORT S
            INNER JOIN USERS U ON S.SERVEBYID = U.ID
            INNER JOIN CUSTOMERS C ON C.ID = S.CUSTOMERID
            WHERE S.ID = ? 
            ORDER BY S.ID DESC
        ", array($id));

        $data = $query->row();

        if (!$data) {
            $pdf->SetFont('helvetica', '', 12);
            $pdf->Cell(0, 10, 'No data found', 0, 1);
            $pdf->Output('Service_Report.pdf', 'I');
            return;
        }

        // Build the report using Cell method
        $this->buildReportWithCells($pdf, $data);
        
        $pdf->Output('Service_Report_' . $data->ID . '.pdf', 'I');
    }

    private function buildReportWithCells($pdf, $data) {
        
        $lh = 6;  // Line height
        
        // Service Report Title
        $pdf->SetFont('helvetica', 'B', 12);
        $pdf->SetTextColor(0, 0, 0);
        $pdf->Cell(0, 8, 'SERVICE REPORT', 0, 1, 'C');
        
        $pdf->Ln(2);
        
        // Report Number Section
        $pdf->SetFont('helvetica', '', 9);
        $pdf->Cell(40, $lh , 'Report No.', 'LTR', 0, 'L');
        $pdf->Cell(50, $lh, 'Equipment & Model : ' . (isset($data->EQUIPMENTMODEL) ? $data->EQUIPMENTMODEL : ''), 1, 0, '');
        $pdf->Cell(35, $lh,'Engineer','LTR',0,'L');
        $pdf->Cell(25, $lh,'Date','LTB',0,'L');
        $pdf->Cell(40, $lh,'Travel Time : ' . (isset($data->TRAVELTIME) ? $data->TRAVELTIME : ''), 1, 1, 'L');

        $pdf->Cell(40, $lh, (isset($data->REPORTNO) ? $data->REPORTNO : ''), 'L', 0, 'C');
        $pdf->Cell(50, $lh, 'SN: ' . (isset($data->SN) ? $data->SN : ''), 1, 0, '');
        $pdf->Cell(35, $lh * 2, $data->NAME, 'LR', 0, 'C');
        $pdf->Cell(25, $lh * 2, date('m-d-Y', strtotime(isset($data->CREATEDDATETIME) ? $data->CREATEDDATETIME : '')), 1, 0, 'C');
        $x = $pdf->getX();
  
        $pdf->Cell(0, $lh ,'Time In: ' . date('m-d-Y', strtotime(isset($data->TIMEIN) ? $data->TIMEIN : '')), 1, 1, 'L');

        $pdf->Cell(40, $lh , '', 'LTR', 0, 'L');
        $pdf->Cell(50, $lh, 'Software Version: ' . (isset($data->SOFTWAREVERSION) ? $data->SOFTWAREVERSION : ''), 'LBR', 0, '');
        $pdf->setX($x);
        $pdf->Cell(0, $lh ,'Time Out: ' . date('m-d-Y', strtotime(isset($data->TIMEOUT) ? $data->TIMEOUT : '')), 1, 1, 'L');

        $pdf->Cell(100, $lh, 'Institution: '  . (isset($data->CUSTOMERNAME) ? $data->CUSTOMERNAME : ''), 1, 0, '');  
        $pdf->Cell(0, $lh,'' , 1, 1, '');  

        $pdf->Ln(4);
        $y = $pdf->getY();

        $pdf->Cell(10, $lh,'PM' , 0, 1, '');  
        $this->Check_Image($pdf, 1, -1, 1, 3, 3, true);
        $pdf->Cell(12, $lh,'   Quarter' , 0, 1, '');  
        $this->Check_Image($pdf, 1  , -1, 1, 3, 3, true);
        $pdf->Cell(12, $lh,'   6 Months' , 0, 1, '');  
        $this->Check_Image($pdf, 1, -1, 1, 3, 3, true);
        $pdf->Cell(12, $lh,'   Annual' , 0, 1, '');   
        
        $pdf->setXY(50,$y);
        $x = $pdf->getX();
        $y = $pdf->getY();
        $pdf->Cell(10, $lh,'  CM' , 0,1, '');  
     
        $pdf->setX($x);
        $this->Check_Image($pdf, 'Y', -1, 1, 3, 3, true);

        $pdf->setXY(90,$y);
        $x = $pdf->getX();
        $pdf->Cell(90, $lh,'Others' , 0, 1, '');  

        $pdf->setX($x);
        $this->Check_Image($pdf, 1, -1, 1, 3, 3, true); 
        $x = $pdf->getX();
        $pdf->Cell(12, $lh,'   Demo / Installation' , 0, 1, '');  

        $pdf->setX($x);
         $this->Check_Image($pdf, 1  , -1, 1, 3, 3, true);
        $x = $pdf->getX();
        $pdf->Cell(12, $lh,'   Pull-out' , 0, 1, '');  
        $pdf->setX($x);
        $this->Check_Image($pdf, 1, -1, 1, 3, 3, true);
        $pdf->Cell(12, $lh,'   Transfer' , 0, 1, '');   
        
        $pdf->Ln(2);
        $pdf->SetFillColor(230, 230, 230); // light gray (RGB)
          $pdf->SetFont('helvetica', 'B',9);
        $pdf->Cell(100, $lh, 'Customer Complaint', 1, 0, 'L', true);  
        $pdf->Cell(0, $lh, 'Cause of Problem', 1, 1, 'L', true);


        $defaultCountCell = 4;
        //$numrows = max($defaultCountCell, count($SHIFT));

        $numrows = max($defaultCountCell, 1);
        
        $pdf->SetFont('helvetica', '',9);
        for ($i = 0; $i < $numrows; $i++) {
   
        $pdf->Cell(100, $lh , '', 'RTB', 0, 'C');
        $pdf->Cell(0, $lh , '', 'LTB', 1, 'C');
       
    }

$pdf->Ln(4);
$pdf->SetFillColor(230, 230, 230); // header background
$pdf->SetFont('helvetica', 'B', 9);
$pdf->Cell(0, $lh, 'Action Taken', 1, 1, 'L', true);

// Switch to normal font
$pdf->SetFont('helvetica', '', 9);
$pdf->SetFillColor(255, 255, 255); // white background

$actionText = isset($data->ACTIONS) ? trim($data->ACTIONS) : '';
$lines = explode("\n", str_replace(["\r\n", "\r"], "\n", $actionText));

// Define minimum number of rows
$minRows = 5;
$totalRows = max(count($lines), $minRows);

// Loop to print each line with border
for ($i = 0; $i < $totalRows; $i++) {
    $text = isset($lines[$i]) ? $lines[$i] : ''; 
    $pdf->Cell(0, $lh, $text, 'TB', 1, 'L'); 
}




$pdf->Ln(4);
$pdf->SetFillColor(230, 230, 230); // header background
$pdf->SetFont('helvetica', 'B', 9);
$pdf->Cell(0, $lh, 'Remarks & Recommendations', 1, 1, 'L', true);

// Switch to normal font
$pdf->SetFont('helvetica', '', 9);
$pdf->SetFillColor(255, 255, 255); // white background

$actionText = isset($data->REMARKS) ? trim($data->REMARKS) : '';
$lines = explode("\n", str_replace(["\r\n", "\r"], "\n", $actionText));

// Define minimum number of rows
$minRows = 5;
$totalRows = max(count($lines), $minRows);

// Loop to print each line with border
for ($i = 0; $i < $totalRows; $i++) {
    $text = isset($lines[$i]) ? $lines[$i] : ''; 
    $pdf->Cell(0, $lh, $text, 'TB', 1, 'L'); 
}

  $pdf->Cell(50, $lh, 'Status after this service', 0, 0, 'L');

$this->Check_Image($pdf, 1, -1, 1, 3, 3, true);
$pdf->Cell(35, $lh,'   Operational' , 0, 0, '');  

$this->Check_Image($pdf, 1, -1, 1, 3, 3, true);
$pdf->Cell(45   , $lh,'   Non-Operational' , 0, 0, '');  


$this->Check_Image($pdf, 1, -1, 1, 3, 3, true);
$pdf->Cell(30, $lh,'   To be Monitored' , 0, 0, '');  

$pdf->Cell(10, $lh,$data->DAYSMONITORED , 'B', 0, ''); 
$pdf->Cell(10, $lh,'days' , 0, 1, '');



$pdf->Ln(4);
$pdf->SetFillColor(230, 230, 230); // header background
$pdf->SetFont('helvetica', 'B', 9);
$pdf->Cell(0, $lh, 'SPARE PART(S) USED', 1, 1, 'C', true);

$pdf->Cell(35, $lh, 'P/N or Ref #', 1, 0, 'L');
$pdf->Cell(70, $lh, 'Description', 1, 0, 'L');
$pdf->Cell(20, $lh, 'Qty', 1, 0, 'C');
$this->Check_Image($pdf, 1, 6, 1.5, 3, 3, true);
$pdf->Cell(0, $lh, '           Free of Charge', 1, 1, 'L');

$pdf->Cell(35, $lh, '', 1, 0, 'L');
$pdf->Cell(70, $lh, '', 1, 0, 'L');
$pdf->Cell(20, $lh, '', 1, 0, 'C');
$this->Check_Image($pdf, 1, 6, 1.5, 3, 3, true);
$pdf->Cell(0, $lh, '           For Monitoring', 1, 1, 'L');

$pdf->Cell(35, $lh, '', 1, 0, 'L');
$pdf->Cell(70, $lh, '', 1, 0, 'L');
$pdf->Cell(20, $lh, '', 1, 0, 'C');
$this->Check_Image($pdf, 1, 6, 1.5, 3, 3, true);
$pdf->Cell(0, $lh, '           Invoice No:', 1, 1, 'L');

$pdf->Cell(35, $lh, '', 1, 0, 'L');
$pdf->Cell(70, $lh, '', 1, 0, 'L');
$pdf->Cell(20, $lh, '', 1, 0, 'C');
$pdf->Cell(0, $lh, '           Total PHP:', 1, 1, 'L');












}

    private function th_style(){
        return ' style="border:1px solid #101010; background-color: #CACACA;" ';
    }

    private function th_blue_style(){
        return ' style="border:1px solid #101010; background-color: #2F5496; color: #FFFFFF;" ';
    }

    private function th_red_style(){
        return ' style="border:1px solid #101010; background-color: #FF0000; color: #FFFFFF;" ';
    }

    private function td_style(){
        return ' style="border:1px solid #101010;" ';
    }
}
?>