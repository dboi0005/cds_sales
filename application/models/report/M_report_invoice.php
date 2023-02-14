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
        $this->Cell(0, 0,'INVOICE', 0, 1, 'R');

        $this->Image( $this->imagePath.'footer.jpg', 0, $this->getPageHeight() - 2.15, $this->getPageWidth(), 0); 
    }
  

    public function Footer() {        
    }
}

class M_report_invoice extends CI_Model {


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


        $sql = $this->db->query("SELECT I.ID, I.CSINO, I.TERMS, I.POSTEDDATETIME, I.DELIVERYDATE, I.TOTALVATAMOUNT, I.TOTALNETOFVAT, I.TOTALAMOUNT,
                C.CUSTOMERNAME, C.ADDRESS,
                U.NAME AS SALESREPNAME
            FROM invoicing I
            INNER JOIN customers C ON C.ID = I.CUSTOMERID
            INNER JOIN users U ON U.ID = I.SALESREPID
            WHERE I.ID=? AND I.POSTED=1 AND I.CANCELLED=0", array($ID))->row();

        if( $sql ){
           

            $pdf->SetTextColor(15, 15, 15);
            
            $pdf->SetFont('calibri', 'B', 11);
            $pdf->Cell(0.8,0, 'Client: ', 0, 0);
            
            $pdf->SetFont('calibri', '', 11);
            $pdf->Cell(4,0, $sql->CUSTOMERNAME, 0, 0);
            
            // $pdf->SetFont('calibri', 'B', 11);
            // $pdf->Cell(0.8,0, 'Invoice ID: ', 0, 0);
            
            // $pdf->SetFont('calibri', '', 11);
            // $pdf->Cell(0,0, $sql->ID, 0, 1);

            $pdf->SetFont('calibri', 'B', 11);
            $pdf->Cell(0.8,0, 'Invoice No: ', 0, 0);
            
            $pdf->SetFont('calibri', '', 11);
            $pdf->Cell(0,0, $sql->CSINO, 0, 1);

            // ----
            $pdf->SetFont('calibri', 'B', 11);
            $pdf->Cell(0.8,0, 'Address: ', 0, 0);

            $pdf->SetFont('calibri', '', 11);
            $pdf->Cell(4,0, $sql->ADDRESS, 0, 0);

            $pdf->SetFont('calibri', 'B', 11);
            $pdf->Cell(0.45,0, 'Date: ', 0, 0);
            
            $pdf->SetFont('calibri', '', 11);
            $pdf->Cell(0,0, date('m/d/Y', strtotime($sql->DELIVERYDATE)), 0, 1);

            
            
            // ----    
            
            $pdf->SetFont('calibri', 'B', 11);
            $pdf->Cell(0.8,0, 'Sales Rep.: ', 0, 0);

            $pdf->SetFont('calibri', '', 11);
            $pdf->Cell(4,0, $sql->SALESREPNAME, 0, 0);

            $pdf->SetFont('calibri', 'B', 11);
            $pdf->Cell(0.5,0, 'Terms: ', 0, 0);

            $pdf->SetFont('calibri', '', 11);
            $pdf->Cell(0,0, $sql->TERMS, 0, 1);
            
            $pdf->Ln(0.2);

            // ------

            


            $details = $this->db->query("SELECT D.QUANTITY, D.PRICE, D.VAT, D.NETOFVAT, D.VATAMOUNT, D.AMOUNT,
                    I.ITEM_NAME,
                    U.CODE, U.UNIT
                FROM invoicingdetails D
                INNER JOIN items I ON I.ID = D.ITEMID
                LEFT JOIN unit U ON U.ID = I.UNITID
                WHERE D.INVOICEID=? AND D.CANCELLED=0
                ORDER BY I.ITEM_NAME ",array($ID))->result();
            
            $pdf->SetFont('times', 'I', 8);
            $pdf->Cell(0,0, 'Invoice Details:', 0, 1);
            
            $pdf->SetFont('calibri', '', 9);
            $tbl ='
            <table cellpadding="2" cellspacing="0">
				<thead>
                    <tr>
                        <th '.$this->th_style().' width="200"><strong>DESCRIPTION</strong></th>
                        <th '.$this->th_style().' align="center" width="50"><strong>UNIT</strong></th>
                        <th '.$this->th_style().' align="center" width="50"><strong>QTY</strong></th>
                        <th '.$this->th_style().' align="center" width="70"><strong>PRICE</strong></th>
                        <th '.$this->th_style().' align="center" width="70"><strong>NET OF VAT</strong></th>
                        <th '.$this->th_style().' align="center" width="70"><strong>VAT</strong></th>
                        <th '.$this->th_style().' align="center" width="0"><strong>AMOUNT</strong></th>
                    </tr>
                </thead>
                <tbody>
                ';

            foreach ($details as $key => $value) {
                $tbl .= '<tr>';
                $tbl .= '<td '.$this->td_style().' width="200">'.$value->ITEM_NAME.'</td>';
                $tbl .= '<td '.$this->td_style().' align="center" width="50">'.$value->CODE.'</td>';
                $tbl .= '<td '.$this->td_style().' align="center" width="50">'.$value->QUANTITY.'</td>';
                $tbl .= '<td '.$this->td_style().' align="right" width="70">'.number_format($value->PRICE, 2).'</td>';
                $tbl .= '<td '.$this->td_style().' align="right" width="70">'.number_format($value->NETOFVAT, 2).'</td>';
                $tbl .= '<td '.$this->td_style().' align="right" width="70">'.number_format($value->VATAMOUNT, 2).'</td>';
                $tbl .= '<td '.$this->td_style().' align="right" width="0">'.number_format($value->AMOUNT, 2).'</td>';
                $tbl .= '</tr>';
            }

            $tbl .= '</tbody></table>';        
            $pdf->writeHTML($tbl, true);


            $pdf->SetFont('calibri', '', 9);
            $pdf->Cell(5.5, 0, 'Net of VAT:', 0, 0, 'R');
            
            $pdf->SetFont('calibri', '', 9);
            $pdf->Cell(0, 0, number_format($sql->TOTALNETOFVAT, 2) , 0, 1, 'R');

            $pdf->SetFont('calibri', '', 9);
            $pdf->Cell(5.5, 0, 'VAT:', 0, 0, 'R');
            
            $pdf->SetFont('calibri', '', 9);
            $pdf->Cell(0, 0, number_format($sql->TOTALVATAMOUNT, 2) , 'B', 1, 'R');
            $pdf->Ln(0.05);

            $pdf->SetFont('calibri', '', 9);
            $pdf->Cell(5.5, 0, 'Total:', 0, 0, 'R');

            $pdf->SetFont('calibri', 'B', 9);
            $pdf->Cell(0, 0, number_format($sql->TOTALAMOUNT, 2) , 0, 1, 'R');
            $pdf->Ln(0.2);
            
            
            $pdf->SetFont('calibri', '', 11);
            $pdf->Cell(0, 0, 'Received by:', 0, 1);
            $pdf->Ln(0.4);
            
            $pdf->Cell(2, 0, 'Signature Over Printed Name', 'T', 0, 'C');
            $pdf->Cell(3.8, 0, '', 0, 0);
            $pdf->Cell(0, 0, 'Date Received', 'T', 0, 'C');
            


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