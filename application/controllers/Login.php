<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {

	private $page_data;

	public function __construct(){
		parent::__construct();

		$this->load->database();
		
		$loginSession 					= $this->session->userdata('id');
		$this->page_data 				= $this->MainModel->pageData();
		$this->page_data['email']   	= $this->MainModel->smtp_settings();
        $cookieModl 					= $this->LoginModel->validateSession($loginSession);
		$this->page_data['user'] 		= $this->LoginModel->user_info($loginSession);
        $this->page_data['social_keys'] = $this->MainModel->social_keys();

		if($cookieModl != "")
		return redirect('enduser');
	}
	
	public function index(){
		$this->form_validation->set_rules('email', 'نام کاربری/ایمیل', 'required');
		$this->form_validation->set_rules('password','رمز عبور', 'trim|required');
		$this->form_validation->set_error_delimiters('<small class="form-text text-danger login-error-text">', '</small>');

		$runValidation = $this->form_validation->run();

		if($runValidation){
			$email = $this->security->xss_clean($this->input->post('email'));
			$password = $this->security->xss_clean($this->input->post('password'));

			$loginId = $this->LoginModel->isValidate($email, $password);
			if($loginId){
				if($loginId['activation']){
					if($loginId['id']){
						$this->session->set_userdata('id',$loginId['id']);
						return redirect('enduser');
					}
					else{
						$this->session->set_flashdata('userMsg','نام کاربری / ایمیل / رمز تطابق ندارد');
						$this->session->set_flashdata('userMsg_class','alert alert-danger');
						return redirect('login/index');
					}
				}
				else{
					$this->session->set_flashdata('userMsg','شما حساب کاربری خود را فعال ننموده اید. لطفا ایمیل خود را بررسی نمایید.');
					$this->session->set_flashdata('userMsg_class','alert alert-danger');
					return redirect('login/index');
				}
			}
			else{
				$this->session->set_flashdata('userMsg','حساب کاربری با این ایمیل یافت نشد.');
				$this->session->set_flashdata('userMsg_class','alert alert-danger');
				return redirect('login/index');
			}
		}
		$themeViewData = $this->page_data;
		$theme_view = $this->page_data['theme_view'];
		$theme_view('login', $themeViewData);
	}

	public function signUp(){
		$this->form_validation->set_rules('fullName','نام کاربری', 'trim|required|min_length[2]|max_length[20]|is_unique[logintbl.fullName]', array('is_unique' => 'نام %s در سیستم موجود است'));
		$this->form_validation->set_rules('email', 'ایمیل', 'trim|required|valid_email|is_unique[logintbl.email]', array('is_unique' => 'شما با %s در سیستم ثبت نام کرده اید.'));
		$this->form_validation->set_rules('phone', 'موبایل', 'required|regex_match[/([0-9\s\-]{7,})(?:\s*(?:#|x\.?|ext\.?|extension)\s*(\d+))?$/]');
		$this->form_validation->set_rules('password','رمز', 'trim|required');
		$this->form_validation->set_rules('userCnPassword', 'تکرار رمز', 'trim|required|matches[password]', array('matches' => '%s تطابق ندارد'));
		$this->form_validation->set_error_delimiters('<small class="form-text text-danger login-error-text">', '</small>');

		$runValidation = $this->form_validation->run();

		if($runValidation){
			
			$post = $this->security->xss_clean($this->input->post());
			$post['fullName'] = str_replace(" ",'',$this->security->xss_clean($this->input->post('fullName')));
			$email = $this->security->xss_clean($this->input->post('email'));
			$password = $this->security->xss_clean($this->input->post('password'));
			unset($post['userCnPassword']);

			$passwordHash = password_hash($password, PASSWORD_DEFAULT);
			$post['password'] = $passwordHash;
			$post['activated'] = '0';
			$post['activationCode'] = md5(time() . rand(1, 100));

			$loginId = $this->LoginModel->addUser($post);
			$smtpDetails = $this->page_data['email'];

			if($loginId){
				$config = Array(
					'charset' 	=> 'utf-8',
					'wordwrap' 	=> TRUE,
					'mailtype' 	=> 'html',
					'newline' 	=> "\r\n",
				);
				
				if($smtpDetails['status'] == 1){
					$config['protocol']  = 'smtp';
					$config['smtp_host'] = $smtpDetails['host'];
					$config['smtp_port'] = $smtpDetails['port'];
					$config['smtp_user'] = $smtpDetails['username'];
					$config['smtp_pass'] = $smtpDetails['password'];
				}
				
				$this->load->library('email', $config);
	
				$this->email->from($smtpDetails['email'],'Melika Rezvani Academy');
				$this->email->to($email);
				
				$this->email->subject('فعال سازی حساب کاربری');
				$this->email->message('<div style="padding:25px;border-radius:5px;background-color:#fff;max-width:500px;margin:30px auto;border: #343a40 1px solid;"><h1 style="font-size: 40px;text-align: center;line-height: initial;font-weight: 700;margin: 0 0 0;">حساب خود را فعال نمایید</h1><p class="loginSignupSubTitle" style="font-size: 15px;line-height: 25px;margin: 10px 0 5px;text-align: center;color: #343a40;font-weight: 400;">لطفا برروی دکمه فعال سازی کلیک نمایید تا حساب شما فعال شود.</p><a href="'.base_url('login/activate/'.$post['activationCode']).'" target="_blank" style="text-align:center;font-size:21px;line-height:40px;margin-top:20px;display:block;padding:.375rem 0;border-radius:.25rem;background-color: #343a40;border-color: #343a40;color: #fff;text-decoration: none;">فعال سازی حساب کاربری</a></div>');
	
				$sendEmail = $this->email->send();
				if(!$sendEmail){
					$this->session->set_flashdata('userMsg','ایمیل smtp شما نادرست است.');
					$this->session->set_flashdata('userMsg_class','alert alert-danger');
				}
				
				$this->session->set_flashdata('userMsg','شما با موفقیت در سیستم ثبت نام کردید. لطفا ایمیل خود را برای فعال سازی بررسی نمایید.');
				$this->session->set_flashdata('userMsg_class','alert alert-success');
			}
			else{
				$this->session->set_flashdata('userMsg','خطایی رخ داده است. لطفا مجددا ثبت نام کنید یا ایمیل خود را بررسی نمایید.');
				$this->session->set_flashdata('userMsg_class','alert alert-danger');
			}

			return redirect('login/signup');
		}		
		$themeViewData = $this->page_data;
		$theme_view = $this->page_data['theme_view'];
		$theme_view('signup', $themeViewData);
	}

	public function activate($direct_code = null) {

		$userActivation = $this->LoginModel->activate($direct_code);

		if($userActivation){
			$this->session->set_flashdata('userMsg','حساب شما با موفقیت فعال شد.');
			$this->session->set_flashdata('userMsg_class','alert alert-success');
			return redirect('login');
		}
		else{
			$this->session->set_flashdata('userMsg','متاسفیم! کدفعال سازی شما اشتباه است. در صورت مشکل با ما تماس بگیرید.');
			$this->session->set_flashdata('userMsg_class','alert alert-danger');
		}
		$themeViewData = $this->page_data;
		$theme_view = $this->page_data['theme_view'];
		$theme_view('activate', $themeViewData);
	}

	public function reset(){

		$email = $this->security->xss_clean($this->input->post('email'));

		if($this->security->xss_clean($this->input->post('submit'))){
			$this->form_validation->set_rules('email', 'ایمیل', 'trim|required|valid_email');
			$this->form_validation->set_error_delimiters('<small class="form-text text-danger login-error-text">', '</small>');
			$runValidation = $this->form_validation->run();

			if($runValidation){
				$isValidEmail 	= $this->LoginModel->isValidEmail($email);
				$id_by_email 	= $this->LoginModel->get_id_by_email($email);
				
				if($isValidEmail){
					// random strint for Hash
					$this->load->helper('string');
					$randomStr 				=  random_string('alnum',12);
					$hashForUser 			= password_hash($randomStr, PASSWORD_DEFAULT);
					$smtpDetails 			= $this->page_data['email'];
					$this->LoginModel->updatePassword($id_by_email, $hashForUser);

					$config = Array(
						'charset' 	=> 'utf-8',
						'wordwrap' 	=> TRUE,
						'mailtype' 	=> 'html',
						'newline' 	=> "\r\n",
					);
					if($smtpDetails['status'] == 1){
						$config['protocol']  = 'smtp';
						$config['smtp_host'] = $smtpDetails['host'];
						$config['smtp_port'] = $smtpDetails['port'];
						$config['smtp_user'] = $smtpDetails['username'];
						$config['smtp_pass'] = $smtpDetails['password'];
					}
					$this->load->library('email', $config);
					$this->email->from($smtpDetails['email'],'Melika Rezvani Academy');
					$this->email->to($email);
					
					$this->email->subject('رمز جدید سالن زیبایی');
					$this->email->message('<div style="padding:25px;border-radius:5px;background-color:#fff;max-width:500px;margin:30px auto;border: #343a40 1px solid;"><h1 style="font-size: 40px;text-align: center;line-height: initial;font-weight: 700;margin: 0 0 0;">رمز جدید</h1><p style="font-size: 15px;line-height: 25px;margin: 10px 0 5px;text-align: center;color: #343a40;font-weight: 400;">شما رمز جدیدی برای نرم افزار تخصیص دادید. رمز جدید شما: '.$randomStr.'</p></div>');
		
					$sendEmail = $this->email->send();
					if(!$sendEmail){
						$this->session->set_flashdata('userMsg','ایمیل smtp اشتباه است.');
						$this->session->set_flashdata('userMsg_class','alert alert-danger');
					}
					
					$this->session->set_flashdata('userMsg','شما رمز جدیدی اختصاص دادید. لطفا ایمیل خود را بررسی نمایید.');
					$this->session->set_flashdata('userMsg_class','alert alert-success');
					return redirect('login');
				}
				else{
					$this->session->set_flashdata('userMsg','ایمیل شما در سیستم موجود نیست.');
					$this->session->set_flashdata('userMsg_class','alert alert-danger');
				}
			}		
		}

		$themeViewData = $this->page_data;
		$theme_view = $this->page_data['theme_view'];
		$theme_view('reset', $themeViewData);
	}
}
