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
        $this->Cell(0, 0,'STOCK-OUT', 0, 1, 'R');

        $this->Image( $this->imagePath.'footer.jpg', 0, $this->getPageHeight() - 2.15, $this->getPageWidth(), 0); 
    }
  

    public function Footer() {        
    }
}

class M_report_stockout extends CI_Model {


	function __construct(){ 
		$this->load->database(); 		
	}


	public function Index($ID=0){
        
		$pdf = new PDF('P', 'in', 'A4', true, 'UTF-8', false, true);
        $this->Tpdf = $pdf;

        // set document information
        $pdf->SetTitle('Invoice ');
        $pdf->SetSubject('Invoice');
        $pdf->SetKeywords('Invoice');

        $pdf->setPrintHeader(true);
        $pdf->setPrintFooter(false);
        $pdf->SetHeaderMargin(0);
        $pdf->SetFooterMargin(0);


        $mlr = 0.75;
        $mt = 1.6;

        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
        $pdf->SetMargins($mlr, $mt, $mlr);
        $pdf->SetAutoPageBreak(TRUE, 1.3);

        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

        if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
            require_once(dirname(__FILE__).'/lang/eng.php');
            $pdf->setLanguageArray($l);
        }
        
        $pdf->AddPage();


        $sql = $this->db->query("SELECT S.ID, S.STOCKDATE,
                U.NAME AS SALESREPNAME, U.DESIGNATION,
                U1.NAME AS PREPAREDNAME, U1.DESIGNATION AS DESIGNATION1
            FROM stockout S
            INNER JOIN users U ON U.ID = S.SALESREPID
            INNER JOIN users U1 ON U1.ID = S.STOCKBY
            WHERE S.ID=? AND S.POSTED=1 AND S.CANCELLED=0", array($ID))->row();

        if( $sql ){
           

            $pdf->SetTextColor(15, 15, 15);
            
            $pdf->SetFont('calibri', 'B', 11);
            $pdf->Cell(0.8,0, 'Sales Rep.: ', 0, 0);

            $pdf->SetFont('calibri', '', 11);
            $pdf->Cell(4,0, $sql->SALESREPNAME, 0, 0);
            
            $pdf->SetFont('calibri', 'B', 11);
            $pdf->Cell(0.8,0, 'Stock No: ', 0, 0);
            
            $pdf->SetFont('calibri', '', 11);
            $pdf->Cell(0,0, $sql->ID, 0, 1);

            // ----

            $pdf->SetFont('calibri', 'B', 11);
            $pdf->Cell(0.9,0, 'Designation: ', 0, 0);
            
            $pdf->SetFont('calibri', '', 11);
            $pdf->Cell(3.9,0, $sql->DESIGNATION, 0, 0);
            

            $pdf->SetFont('calibri', 'B', 11);
            $pdf->Cell(0.8,0, 'Stock Date: ', 0, 0);
            
            $pdf->SetFont('calibri', '', 11);
            $pdf->Cell(0,0, date('m/d/Y', strtotime($sql->STOCKDATE)), 0, 1);

            
            $pdf->Ln(0.2);

            // ------

            


            $details = $this->db->query("SELECT SD.QUANTITY, SD.EXPIRYDATE, SD.SOID,
                    I.ITEM_NAME,
                    U.CODE, U.UNIT,
                    C.CUSTOMERNAME
                FROM stockoutdetails SD 
                INNER JOIN orderdetails D ON D.ID = SD.SODID
                INNER JOIN orders O ON O.ID = D.HEADERID
                INNER JOIN customers C ON C.ID = O.CUSTOMERID
                INNER JOIN items I ON I.ID = D.ITEMID
                LEFT JOIN unit U ON U.ID = I.UNITID
                WHERE SD.HEADERID=? AND SD.CANCELLED=0
                ORDER BY C.CUSTOMERNAME, I.ITEM_NAME ",array($ID))->result();
            
            $pdf->SetFont('times', 'I', 8);
            $pdf->Cell(0,0, 'Details:', 0, 1);
            
            $pdf->SetFont('calibri', '', 9);
            $tbl ='
            <table cellpadding="2" cellspacing="0">
				<thead>
                    <tr>
                        <th '.$this->th_style().' width="40"><strong>SO No.</strong></th>
                        <th '.$this->th_style().' width="230"><strong>Client</strong></th>
                        <th '.$this->th_style().' width="150"><strong>Item</strong></th>
                        <th '.$this->th_style().' align="center" width="70"><strong>Unit</strong></th>
                        <th '.$this->th_style().' align="center" width="50"><strong>Qty</strong></th>
                        <th '.$this->th_style().' align="center" width="0"><strong>Expiry Date</strong></th>
                    </tr>
                </thead>
                <tbody>
                ';

            foreach ($details as $key => $value) {
                $tbl .= '<tr>';
                $tbl .= '<td '.$this->td_style().' width="40">'.$value->SOID.'</td>';
                $tbl .= '<td '.$this->td_style().' width="230">'.$value->CUSTOMERNAME.'</td>';
                $tbl .= '<td '.$this->td_style().' width="150">'.$value->ITEM_NAME.'</td>';
                $tbl .= '<td '.$this->td_style().' align="center" width="70">'.$value->CODE.'</td>';
                $tbl .= '<td '.$this->td_style().' align="center" width="50">'.number_format($value->QUANTITY, 0).'</td>';
                $tbl .= '<td '.$this->td_style().' align="center" width="0">'.(is_null($value->EXPIRYDATE) ? '' : date('m/d/Y',strtotime($value->EXPIRYDATE))).'</td>';
                $tbl .= '</tr>';
            }

            $tbl .= '</tbody></table>';        
            $pdf->writeHTML($tbl, true);

            $pdf->Ln(0.2);
            
            
            $pdf->SetFont('calibri', '', 11);
            $pdf->Cell(4, 0, 'Prepared by:', 0, 0);
            $pdf->Cell(0, 0, 'Received by:', 0, 1);
            $pdf->Ln(0.3);
            
            $pdf->Cell(2, 0, $sql->PREPAREDNAME, 'B', 0, 'C');
            $pdf->Cell(2, 0, '', 0, 0, 'C');
            $pdf->Cell(2, 0, '', 'B', 1, 'C');
            
            $pdf->Cell(2, 0, $sql->DESIGNATION1, 0, 0, 'C');
            $pdf->Cell(2, 0, '', 0, 0, 'C');
            $pdf->Cell(2, 0, 'Signature Over Printed Name', 0, 1, 'C');
            
            

            // ob_end_clean();
            $pdf->Output('Invoice_'.$ID.'.pdf', 'I');
        }
        else{
            // ob_end_clean();
            $pdf->Output('Invalid_Invoice.pdf', 'I');
        }

	 
	}

    public function th_style(){
		return ' style="border:1px solid #7A7A7A; background-color: #CACACA;" ';
	}

    public function td_style(){
		return ' style="border:1px solid #7A7A7A;" ';
	}

}

?>
