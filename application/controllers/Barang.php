<?php
defined('BASEPATH') OR exit('No direct script access allowed');
error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED);

class Barang extends CI_Controller {
	function __construct(){
		parent::__construct();
		$this->load->helper('url');
		$this->load->model('M_barang');
	}
	public function index()
	{
		$this->load->view('Header');
		$this->load->view('Barang/V_barang');
		$this->load->view('Footer');
	}
	public function tambah()
	{
		$this->load->view('Header');
		$this->load->view('Barang/T_barang');
		$this->load->view('Footer');
	}
	function tambah_aksi(){
		$data = array(
		'id_barang' => $this->input->post('id_barang'),
		'nama_barang' => $this->input->post('nama_barang'),
		'spesifikasi' => $this->input->post('spesifikasi'),
		'lokasi' => $this->input->post('lokasi'),
		'kondisi' => $this->input->post('kondisi'),
		'sumber_dana' => $this->input->post('sumber_dana')
		);
		$kd=htmlspecialchars($this->input->post('id_barang',TRUE),ENT_QUOTES);
		$nm=htmlspecialchars($this->input->post('nama_barang',TRUE),ENT_QUOTES);
		$sp=htmlspecialchars($this->input->post('spesifikasi',TRUE),ENT_QUOTES);
		$config['charset'] = 'iso-8859-1';
		$config['wordwrap'] = TRUE;
		$config['mailtype'] = 'html';
	   // load library email
        $this->load->library('PHPMailerAutoload');       
        $mail = new PHPMailer();
        //$mail->SMTPDebug = 1;
        $mail->Debugoutput = 'html';       
        // set smtp
        $mail->isSMTP();
        $mail->Host = "ssl://smtp.gmail.com"; 
        $mail->Port = '465';
        $mail->SMTPAuth = true;
		$mail->SMTPSecure = 'TLS';
        $mail->Username = 'faisalkurnia240603@gmail.com';
        $mail->Password = 'kjwvzcyoqjshwerh';
       // $mail->WordWrap = 50;  
        // set email content
        $mail->setFrom('*********@gmail.com', 'Pendaftaran Barang');
        $mail->addAddress('kyawwin.pt@gmail.com'); // Add a recipient
        #$mail->addReplyTo('info@example.com', 'Information');
        //$mail->addCC('info@example.com', 'Information');
        //$mail->addBCC('info@example.com', 'Information');
		//$mail->addAttachment('abc.jpg');  
        $mail->Subject = 'Pendaftaran Barang';
		$message = "Yth Bapak/Ibu


Bismillahirrohmanirrohim, Assalamu'alaikum Wr. Wb


Selamat anda telah berhasil melakukan registrasi online, untuk kelengkapan dokumen persyaratan dilakukan di Gudang dan untuk jadwal barang penerimaan akan kami informasikan lebih lanjut. 
Kode Barang			       ".$kd."	
Nama Barang			       ".$nm."	
Spesifikasi			       ".$sp."	


Terima kasih atas perhatian dan kerjasamanya.
		


Regards,


STMIK Bani Saleh.
Jl. Mayor M. Hasibuan No 68, Margahayu, Bekasi Timur, Kota Bekasi, Jawa Barat 17113
Website : stmik.banisaleh.ac.id
Mobile : 0811-9999-999
E-Mail : abc@gmail.com
Islamic Campus of Software Development and Networking";
        $mail->Body =  $message;
        $mail->SMTPKeepAlive = true;     
		$mail->Mailer = "smtp"; 
        $mail->send();

		$this->M_barang->input_data($data,'barang');
		redirect('Barang/index');
	}
	function edit($id){
		$data['Barang'] = $this->M_barang->edit_data($id);
		$this->load->view('Header');
		$this->load->view('Barang/U_barang',$data);
		$this->load->view('Footer');
	} 
	function update(){
		$id_barang = $this->input->post('id_barang');
		$nama_barang = $this->input->post('nama_barang');
		$spesifikasi = $this->input->post('spesifikasi');
		$lokasi = $this->input->post('lokasi');
		$kondisi = $this->input->post('kondisi');
		$sumber_dana = $this->input->post('sumber_dana');
				
	$data = array(
			'nama_barang' => $nama_barang,
			'spesifikasi' => $spesifikasi,
			'lokasi' => $lokasi,
			'kondisi' => $kondisi,
			'sumber_dana' => $sumber_dana
	); 
	$where = array(
		'id_barang' => $id_barang
	); 
	$this->M_barang->update_data($where,$data,'barang');
	redirect('Barang/index');
	}
	function hapus($id){
		$where = array('id_barang' => $id);
		$this->M_barang->hapus_data($where,'barang');
		redirect('Barang/index');
	} 
} 
