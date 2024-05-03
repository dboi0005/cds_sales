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
        $this->Cell(0, 0,'Weekly Activity Report', 0, 1, 'R');
             
        $this->Image( $this->imagePath.'footer.jpg', 0, $this->getPageHeight() - 2.15, $this->getPageWidth(), 0); 
    }
  

    public function Footer() { 

    }
}

class M_report_dar_weekly extends CI_Model {


	function __construct(){ 
		$this->load->database(); 		
	}


	public function Index($dateFrom, $dateTo){
        
		$pdf = new PDF('P', 'in', 'A4', true, 'UTF-8', false, true);
        $this->Tpdf = $pdf;

        // set document information
        $pdf->SetTitle('DAR');
        $pdf->SetSubject('DAR');
        $pdf->SetKeywords('DAR');

        $pdf->setPrintHeader(true);
        $pdf->setPrintFooter(false);
        $pdf->SetHeaderMargin(0);
        $pdf->SetFooterMargin(0);


        $mlr = 0.25;
        $mt = 2.4;

        $pdf->SetDefaultMonospacedFont(PDF_FONT_MONOSPACED);
        $pdf->SetMargins($mlr, $mt, $mlr);
        $pdf->SetAutoPageBreak(TRUE, 1.8);

        $pdf->setImageScale(PDF_IMAGE_SCALE_RATIO);

        if (@file_exists(dirname(__FILE__).'/lang/eng.php')) {
            require_once(dirname(__FILE__).'/lang/eng.php');
            $pdf->setLanguageArray($l);
        }
        
        $pdf->AddPage('L');

		$pdf->SetTextColor(15, 15, 15);
            
		$pdf->SetFont('calibri', '', 10);
		$pdf->Cell(0,0, 'Date Activity: '.date('m/d/Y',strtotime($dateFrom)).' - '.date('m/d/Y',strtotime($dateTo)), 0, 1);
		

		$pdf->Ln();

		$dates = array();
		$startDate = date('Y-m-d',strtotime($dateFrom));

		while (strtotime($startDate) <= strtotime($dateTo) ) {
			$dates[] = $startDate;

			$startDate = date('Y-m-d', strtotime('+1 days '.$startDate));
		}

		$users = array();

		$sql = $this->db->query("SELECT U.LASTNAME, U.FIRSTNAME, V.TYPEOFVISIT, V.ISCENSUS, DATE(A.DATECOVERED) AS DATECOVERED, COUNT(A.ID) as COUNT_ACTIVITY
                                    
            FROM activity A
			INNER JOIN activityvisit V ON V.ID = A.ACTIVITYVISITID
			INNER JOIN users U ON U.ID = A.SALESREPID 
            WHERE  A.DATECOVERED BETWEEN ? AND ? AND A.POSTED=1 AND A.CANCELLED=0
			GROUP BY U.LASTNAME, U.FIRSTNAME, V.TYPEOFVISIT, V.ISCENSUS, DATE(A.DATECOVERED)
            ORDER BY U.LASTNAME, U.FIRSTNAME, A.DATECOVERED", array(
				date('Y-m-d 00:00:00',strtotime($dateFrom)), 
				date('Y-m-d 23:59:59',strtotime($dateTo))
			))->result();

		foreach ($sql as $key => $value) {
			
			$userKey = NULL;
			foreach ($users as $key1 => $value1) {
				if( $value1['LASTNAME'] == strtoupper($value->LASTNAME) && $value1['FIRSTNAME'] == strtoupper($value->FIRSTNAME) ){ $userKey = $key1; }
			}

			if( is_null($userKey) ){
				
				$userKey = count($users);

				$users[] = array(
					'LASTNAME' => strtoupper($value->LASTNAME),
					'FIRSTNAME' => strtoupper($value->FIRSTNAME),
					'VISITS' => array()
				);
				

				foreach ($dates as $key1 => $value1) {
					$users[$userKey]['VISITS'][$key1] = array('CLIENT'=> 0, 'CENSUS'=>0);
				}
			}
			
			foreach ($dates as $key1 => $value1) {
				if( strtotime($value1) == strtotime($value->DATECOVERED) ){
					if( $value->ISCENSUS ){
						$users[$userKey]['VISITS'][$key1]['CENSUS'] += (int)$value->COUNT_ACTIVITY; 
					}
					else{
						$users[$userKey]['VISITS'][$key1]['CLIENT'] += (int)$value->COUNT_ACTIVITY; 
					}
				}
			}

		}


		$pdf->SetFont('calibri', '', 9);
		$tbl ='
			<table cellpadding="2" cellspacing="0">
			<thead>
				<tr>
					<th '.$this->th_style().' width="120"><strong>Representative</strong></th>';

		foreach ($dates as $key => $value) {			
			$tbl .='<th '.$this->th_style().' align="center" width="50"><strong>'.date('d',strtotime($value)).'</strong></th>';
		}
		
		$tbl .=		'<th '.$this->th_style().' align="center" width="80"><strong>Total</strong></th>
				</tr>
			</thead>
			<tbody>
			';

		foreach ($users as $key => $value) {
			$tbl .= '<tr>';
			$tbl .= '<td '.$this->td_style().' width="120">'.$value['LASTNAME'].', '.$value['FIRSTNAME'].'</td>';
			
			$totalClient = 0;
			$totalCensus = 0;

			foreach ($value['VISITS'] as $key1 => $value1) {
				$tbl .= '<td '.$this->td_style().' width="25" align="center">';
								
				if( $value1['CLIENT'] > 0 ){
					$tbl .= $value1['CLIENT'];
					$totalClient += $value1['CLIENT'];
				}

				$tbl .='</td>';


				$tbl .= '<td '.$this->td_style().' width="25" align="center">';

				if( $value1['CENSUS'] > 0 ){
					$tbl .= '<strong style="color:blue;">'.$value1['CENSUS'].'</strong>';
					$totalCensus += $value1['CENSUS'];
				}		

				$tbl .='</td>';
			}
			
			$tbl .= '<td '.$this->td_style().' width="80" align="center">'.$totalClient.' | <strong style="color:blue;">'.$totalCensus.'</strong></td>';	
			
			
			$tbl .= '</tr>';
		}


		$tbl .= '</tbody></table>';        
		$pdf->writeHTML($tbl, true);

		$pdf->Ln(0.2);
		
		$pdf->Output('Weekly_Activity_Report.pdf', 'I');
	 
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
