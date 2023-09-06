<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once getcwd() .'/application/libraries/tpdf8/tcpdf.php';

class PDF extends TCPDF{ 

    public $imagePath;
    
    public function Header() {
        
        $this->imagePath = dirname(__FILE__).'/images/';
        $this->Image( $this->imagePath.'header.jpg', 0, 0, $this->getPageWidth(), 0); 
        
        $this->SetXY(0,0);

        $this->SetTextColor(60, 60, 60);
        $this->SetFont('arial', 'B', 28);

        $this->Ln(0.4);
        $this->Cell(0, 0,'Billing Statement', 0, 1, 'R');
             
        $this->Image( $this->imagePath.'footer.jpg', 0, $this->getPageHeight() - 2.15, $this->getPageWidth(), 0); 
    }
  

    public function Footer() { 

    }
}

class M_report_billing extends CI_Model {


	function __construct(){ 
		$this->load->database(); 		
	}


	public function Index($CUSTOMERID=0, $INVOICES=0, $DYNAMIC_DUE_DATE){
        
		$pdf = new PDF('P', 'in', 'A4', true, 'UTF-8', false, true);
        $this->Tpdf = $pdf;

        // set document information
        $pdf->SetTitle('Billing ');
        $pdf->SetSubject('Billing');
        $pdf->SetKeywords('Billing');

        $pdf->setPrintHeader(true);
        $pdf->setPrintFooter(false);
        $pdf->SetHeaderMargin(0);
        $pdf->SetFooterMargin(0);


        $mlr = 1;
        $mt = 1.5;

        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
        $pdf->SetMargins($mlr, $mt, $mlr);
        $pdf->SetAutoPageBreak(TRUE, 1.8);

        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

        if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
            require_once(dirname(__FILE__).'/lang/eng.php');
            $pdf->setLanguageArray($l);
        }
        
        $pdf->AddPage();


        $sql = $this->db->query("SELECT C.CUSTOMERNAME, C.REPRESENTATIVE, C.ADDRESS
            FROM customers C 
            WHERE C.ID=? AND C.CANCELLED=0", array($CUSTOMERID))->row();

        if( $sql ){

                       
            $pdf->SetTextColor(15, 15, 15);
            
            $pdf->SetFont('arial', 'B', 12);
            $pdf->Cell(4.7,0, 'Cerebro Diagnostic System', 'LTR', 0);
            $pdf->Cell(0,0, 'DATE:', 'LTR', 1);
                        
            $pdf->SetFont('arial', '', 12);
            $pdf->Cell(4.7, 0, 'Unit D, Alwana Town Homes, Zone 4, National Highway, ', 'LR', 0);

            $pdf->SetFont('arial', 'B', 12);
            $pdf->Cell(0, 0, strtoupper(date('F d,', strtotime($DYNAMIC_DUE_DATE))), 'LR', 1);
            
            $pdf->SetFont('arial', '', 12);
            $pdf->Cell(4.7, 0, 'Cugman, Cagayan de Oro City', 'LBR', 0);
            
            $pdf->SetFont('arial', 'B', 12);
            $pdf->Cell(0, 0, date('Y', strtotime($DYNAMIC_DUE_DATE)), 'LBR', 1);
            $pdf->Ln(0.1);

            // -------
            
            $pdf->SetFont('arial', '', 12);
            $pdf->Cell(0,0, 'Client: ', 0, 1);

            $pdf->SetFont('arial', 'B', 12);
            $pdf->Cell(0,0, $sql->REPRESENTATIVE, 0,1);
            
            $pdf->SetFont('arial', '', 12);
            $pdf->Cell(0,0, 'Proprietor', 0, 1);
            
            $pdf->SetFont('arial', 'B', 12);
            $pdf->Cell(0,0, $sql->CUSTOMERNAME, 0,1);

            $pdf->SetFont('arial', '', 12);
            $pdf->MultiCell(0, 0, $sql->ADDRESS, 0, 'L');
            $pdf->Ln(0.1);
            //  -----

            $pdf->SetFont('arial', '', 12);
            $pdf->Cell(0,0, 'Statement Details:', 0, 1);
            
            $listInvoice = explode('-', $INVOICES);            
            
            $details = $this->db->query("SELECT I.* ,
                    (SELECT SUM(RD.NETAMOUNT) 
                    FROM receipt R
                    LEFT JOIN receiptdetails RD ON RD.RECEIPTID = R.ID
                    WHERE R.POSTED=1 AND RD.INVOICEID=I.ID AND RD.CANCELLED=0  LIMIT 1) AS PAIDAMOUNT

                FROM invoicing I
                WHERE I.ID IN ? AND I.CANCELLED=0
                ORDER BY I.CSINO DESC ", array($listInvoice))->result();
            
            $TOTAL = 0;
            $total3060 = 0;
            $total6190 = 0;
            $total91100 = 0;

            $pdf->SetFont('arial', '', 12);

            $tbl ='
            <table cellpadding="2" cellspacing="0">
				<thead>
                    <tr>
                        <th '.$this->th_blue_style().' width="138">INVOICE NO</th>
                        <th '.$this->th_blue_style().' width="120">DELIVERY DATE</th>
                        <th '.$this->th_blue_style().' width="120">DUE<br>DATE</th>
                        <th '.$this->th_blue_style().' align="right" width="130">AMOUNT</th>
                        <th '.$this->th_red_style().' align="center" width="0">AGING</th>
                    </tr>
                </thead>
                <tbody>
                ';

            foreach ($details as $key => $value) {
                // actual aging for due date
                // $diff = date_diff( date_create(date('Y-m-d',strtotime($value->DELIVERYDATE))), date_create(date('Y-m-d', time())) );
                // $value->AGE = $diff->format("%a") + 2;

                //dynamic aging
                $diff = date_diff( date_create(date('Y-m-d',strtotime($value->DELIVERYDATE))), date_create(date('Y-m-d', strtotime($DYNAMIC_DUE_DATE))) );
                $value->AGE = $diff->format("%a");
            }

            usort($details, function($a, $b) {
                return $b->AGE - $a->AGE;
            });

            foreach ($details as $key => $value) {

                $value->DUEDATE = date('Y-m-d',strtotime('+'. $value->TERMS.' days '.$value->DELIVERYDATE));
                

                $balanceAmt = (float)$value->TOTALAMOUNT - (float)$value->PAIDAMOUNT;
                $tbl .= '<tr>';
                $tbl .= '<td '.$this->td_style().' width="138">'.$value->CSINO.'</td>';
                $tbl .= '<td '.$this->td_style().' width="120">'.date('m/d/Y',strtotime($value->DELIVERYDATE)).'</td>';
                $tbl .= '<td '.$this->td_style().' width="120">'.date('m/d/Y',strtotime($value->DUEDATE)).'</td>';
                $tbl .= '<td '.$this->td_style().' align="right" width="130">'.number_format($balanceAmt, 2).'</td>';
                $tbl .= '<td '.$this->td_style().' align="center" width="0">'.number_format($value->AGE, 0).'</td>';
                $tbl .= '</tr>';

                $TOTAL = $TOTAL + $balanceAmt;

                if( $value->AGE < 30 ){  }
                else if( $value->AGE >= 30 && $value->AGE <= 60 ){ $total3060 += $balanceAmt; }
                else if( $value->AGE >= 61 && $value->AGE <= 90 ){ $total6190 += $balanceAmt; }
                else { $total91100 += $balanceAmt; }
            }



            // extra lines
            if( count($details) == 1 ){
                $tbl .= '<tr>';
                $tbl .= '<td '.$this->td_style().' width="138"></td>';
                $tbl .= '<td '.$this->td_style().' width="120"></td>';
                $tbl .= '<td '.$this->td_style().' width="120"></td>';
                $tbl .= '<td '.$this->td_style().' width="130"></td>';
                $tbl .= '<td '.$this->td_style().' width="0"></td>';
                $tbl .= '</tr>';
            }
            
            $tbl .= '<tr>';
            $tbl .= '<td '.$this->td_style().' align="right" colspan="3"><strong>TOTAL AMOUNT</strong></td>';
            $tbl .= '<td '.$this->td_style().' align="right" width="130"><strong>'.number_format($TOTAL, 2).'</strong></td>';
            $tbl .= '<td '.$this->td_style().' align="center" width="0"></td>';
            $tbl .= '</tr>';

            $tbl .= '</tbody></table>';        
            $pdf->writeHTML($tbl, false);
            $pdf->Ln(0.1);

            $pdf->SetLineStyle(array('width' => 0.01, 'cap' => 'butt', 'join' => 'miter', 'dash' => 3, 'color' => array(50, 50, 50)));

            $pdf->SetFont('arial', 'B', 12);            
            $pdf->MultiCell(0.7, 0, "30-60\nDAYS", 1, 'L', false, 0);
            $pdf->MultiCell(1.4, 0.425, $total3060 ? number_format($total3060, 2) : '', 1, 'C', false, 0);

            $pdf->MultiCell(0.7, 0, "61-90\nDAYS", 1, 'L', false, 0);
            $pdf->MultiCell(1.4, 0.425, $total6190 ? number_format($total6190, 2) : '', 1, 'C', false, 0);

            $pdf->SetTextColor(255, 0, 0);

            $pdf->MultiCell(0.7, 0, "91-100\nDAYS", 1, 'L', false, 0);
            $pdf->MultiCell(0, 0.425, $total91100 ? number_format($total91100, 2) : '', 1, 'C', false, 0);
            
            $pdf->SetLineStyle(array('width' => 0.01, 'cap' => 'butt', 'join' => 'miter', 'dash' => 0, 'color' => array(10, 10, 10)));

            $pdf->SetTextColor(15, 15, 15);

            $pdf->Ln();
            $pdf->Ln(0.15);
            
            $pdf->SetFont('arial', '', 12);
            
            $pdf->MultiCell(0, 0, "Thank you for continued patronage on our Company’s products and services. For inquiries and clarifications, you can reach us through these numbers:", 0, 'L');
            $pdf->Ln(0.15);
            
            $pdf->SetFont('arial', 'B', 12);
            $pdf->MultiCell(0, 0, "CEO/TEAM Leader: 09260235049\nHR Admin/Accounting and Finance: 09757805418", 0, 'L');
            $pdf->Ln(0.5);
            
            $pdf->SetFont('arial', '', 12);
            $pdf->Cell(0, 0, 'Respectfully,', 0, 1);
            $pdf->Ln(0.2);
            
            $pdf->Cell(0, 0, 'Engr. Arsenio Pacheco', 0, 1);
            
            $pdf->SetFont('arial', 'B', 12);
            $pdf->Cell(0, 0, "  CEO/Team Leader", 0, 1);
            $pdf->Ln(0.4);
            
            $pdf->Cell(0, 0, 'Received By:', 0, 1);
            $pdf->Ln(0.2);
            
            $pdf->Cell(2.5, 0, 'Signature over Printed Name', 'T', 0, 'C');
            $pdf->Cell(0.5, 0, '', 0, 0);
            $pdf->Cell(1, 0, 'Date', 'T', 1, 'C');
            // ob_end_clean();
            $pdf->Output('SOA_'.$CUSTOMERID.'.pdf', 'I');

        }
        else{

            // ob_end_clean();
            $pdf->Output('Invalid_SOA.pdf', 'I');
        }

	 
	}

    public function th_style(){
		return ' style="border:1px solid #101010; background-color: #CACACA;" ';
	}

    public function th_blue_style(){
		return ' style="border:1px solid #101010; background-color: #2F5496; color: #FFFFFF;" ';
	}

    public function th_red_style(){
		return ' style="border:1px solid #101010; background-color: #FF0000; color: #FFFFFF;" ';
	}

    public function td_style(){
		return ' style="border:1px solid #101010;" ';
	}

}

?>